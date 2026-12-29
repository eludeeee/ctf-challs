package purplecraft.chatguard;

import org.bukkit.ChatColor;
import org.bukkit.Material;
import org.bukkit.block.Block;
import org.bukkit.block.Lectern;
import org.bukkit.entity.Entity;
import org.bukkit.entity.Player;
import org.bukkit.entity.Projectile;
import org.bukkit.event.EventHandler;
import org.bukkit.event.EventPriority;
import org.bukkit.event.Listener;
import org.bukkit.event.block.Action;
import org.bukkit.event.block.SignChangeEvent;
import org.bukkit.event.entity.EntityDamageByEntityEvent;
import org.bukkit.event.entity.PlayerDeathEvent;
import org.bukkit.event.inventory.PrepareAnvilEvent;
import org.bukkit.event.player.AsyncPlayerChatEvent;
import org.bukkit.event.player.PlayerCommandPreprocessEvent;
import org.bukkit.event.player.PlayerEditBookEvent;
import org.bukkit.event.player.PlayerInteractEvent;
import org.bukkit.event.player.PlayerJoinEvent;
import org.bukkit.inventory.ItemStack;
import org.bukkit.inventory.meta.BookMeta;
import org.bukkit.inventory.meta.ItemMeta;
import org.bukkit.plugin.java.JavaPlugin;
import org.bukkit.projectiles.ProjectileSource;

import java.util.ArrayList;
import java.util.List;
import java.util.Set;

/**
 * ChatGuard — lets the CTF's Log4Shell vuln keep working on the SERVER while
 * making sure no payload one player types can ever reach ANOTHER player's client
 * (an unpatched client could otherwise be popped by the broadcast — see the
 * historic Minecraft Log4Shell client-side vector). Participant safety first.
 *
 * The single tell of every log4j lookup is the literal token "${" — even the
 * obfuscated forms (${${::-j}ndi:...}) must start with it, so one substring
 * check is a complete detector. We handle every path where a "${" a player
 * controls could be relayed to, and logged by, someone else's client:
 *
 *   1. CHAT              -> keep ONLY the sender as recipient; do NOT cancel, so
 *                           the console still logs the raw line (the intended
 *                           server-side log4j trigger) and the sender's own RCE
 *                           callback still fires. This is the intended solve path
 *                           and it is fully preserved.
 *   2. COMMANDS          -> /me, /tell, /msg, /say, ... relay text to others.
 *                           Deny-by-default: any command carrying "${" is
 *                           cancelled, EXCEPT AuthMe auth commands (their args
 *                           never reach other players, so a password containing
 *                           "${" must still be able to log in).
 *   3. DEATH MESSAGES    -> a renamed item/mob can push "${...}" into the death
 *                           line that is broadcast + logged. Neutralise it.
 *   4. ANVIL             -> stop a "${...}" display name being attached to an
 *                           item in the first place (the source of 3 and of
 *                           tooltips).
 *   5. SIGNS             -> placed-sign text is pushed to nearby clients.
 *   6. BOOKS             -> written-book title/pages are shown to any reader.
 *   7. LECTERN BOOKS     -> a written book placed on a lectern renders its pages
 *                           to whoever opens it; neutralise the stored book.
 *
 * Handler 8 sends a join disclaimer (informational). Handler 9 is anti-grief:
 * player-vs-player damage is cancelled (belt-and-suspenders for pvp=false in
 * server.properties) — it is NOT a log4j filter.
 *
 * Ordinary content (no "${") is left completely untouched, so chat, signs,
 * books, item names and the "find 64 diamonds" social gimmick all work normally.
 */
public final class ChatGuard extends JavaPlugin implements Listener {

    /** The one token every log4j lookup must contain. */
    private static final String LOOKUP = "${";

    /**
     * AuthMe commands whose arguments are NEVER shown to other players. These
     * must keep working even if a chosen password happens to contain "${", so
     * they are exempt from the deny-by-default command filter. (Their args only
     * ever reach the server console / AuthMe, not another client.)
     */
    private static final Set<String> AUTH_ALLOW = Set.of(
        "login", "l", "log",
        "register", "reg",
        "changepassword", "changepass",
        "unregister", "unreg",
        "logout",
        "email", "addemail", "changeemail",
        "captcha", "code", "totp", "2fa"
    );

    @Override
    public void onEnable() {
        getServer().getPluginManager().registerEvents(this, this);
        getLogger().info("ChatGuard enabled: lookup-bearing text is sender-only / neutralised on every broadcast path.");
    }

    private static boolean hasLookup(String s) {
        return s != null && s.contains(LOOKUP);
    }

    /**
     * Break the "${" token with a zero-width space so log4j can never parse it as
     * a lookup, while the text still reads normally on cosmetic paths (signs,
     * books, death messages, item names).
     */
    private static String neutralise(String s) {
        return s == null ? null : s.replace(LOOKUP, "$​{");
    }

    // 1) CHAT — sender-only recipients; event NOT cancelled (server still logs =
    //    intended trigger). LOWEST priority so we prune before other chat plugins.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onChat(AsyncPlayerChatEvent event) {
        if (!hasLookup(event.getMessage())) return;
        final Player sender = event.getPlayer();
        event.getRecipients().removeIf(r -> !r.equals(sender));
    }

    // 2) COMMANDS — deny-by-default for any command carrying "${", except AuthMe
    //    auth commands. Cancelling stops both the relay to other clients and the
    //    console log for that command; the intended trigger stays on chat.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onCommand(PlayerCommandPreprocessEvent event) {
        String msg = event.getMessage();
        if (!hasLookup(msg)) return;
        String word = msg.substring(1).split("\\s+", 2)[0].toLowerCase();
        int colon = word.indexOf(':'); // strip a "plugin:cmd" prefix
        if (colon >= 0) word = word.substring(colon + 1);
        if (AUTH_ALLOW.contains(word)) return;
        // Silent cancel: the command never EXECUTES, so /me, /msg, /say, ... never
        // relay the payload to another player's client (the only thing that
        // matters for participant safety). Paper still writes an "issued server
        // command: ..." line to the CONSOLE, which log4j evaluates server-side —
        // but that console line is never sent to another player's client, so it
        // cannot pop anyone; it only gives the sender an extra server-side
        // trigger, which is harmless. No feedback, so no hint a filter exists.
        event.setCancelled(true);
    }

    // 3) DEATH MESSAGES — neutralise before the line is broadcast + logged.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onDeath(PlayerDeathEvent event) {
        if (hasLookup(event.getDeathMessage())) {
            event.setDeathMessage(neutralise(event.getDeathMessage()));
        }
    }

    // 4) ANVIL — neutralise a "${...}" display name at the source.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onAnvil(PrepareAnvilEvent event) {
        ItemStack result = event.getResult();
        if (result == null || !result.hasItemMeta()) return;
        ItemMeta meta = result.getItemMeta();
        if (meta != null && meta.hasDisplayName() && hasLookup(meta.getDisplayName())) {
            meta.setDisplayName(neutralise(meta.getDisplayName()));
            result.setItemMeta(meta);
            event.setResult(result);
        }
    }

    // 5) SIGNS — neutralise any line pushed to nearby clients.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onSign(SignChangeEvent event) {
        String[] lines = event.getLines();
        for (int i = 0; i < lines.length; i++) {
            if (hasLookup(lines[i])) event.setLine(i, neutralise(lines[i]));
        }
    }

    // 6) BOOKS — neutralise title + pages shown to any reader.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onBook(PlayerEditBookEvent event) {
        BookMeta meta = event.getNewBookMeta();
        boolean changed = false;
        if (hasLookup(meta.getTitle())) {
            meta.setTitle(neutralise(meta.getTitle()));
            changed = true;
        }
        List<String> pages = new ArrayList<>(meta.getPages());
        for (int i = 0; i < pages.size(); i++) {
            if (hasLookup(pages.get(i))) {
                pages.set(i, neutralise(pages.get(i)));
                changed = true;
            }
        }
        if (changed) {
            meta.setPages(pages);
            event.setNewBookMeta(meta);
        }
    }

    // 7) LECTERN BOOKS — a written book placed on a lectern renders its pages to
    //    whoever opens it (a path PlayerEditBookEvent misses for books authored
    //    elsewhere). On right-click, neutralise the stored book; if we changed it
    //    we cancel this open so the raw text is never sent, and the next click
    //    reads the clean book. Books without "${" are untouched (normal reading).
    @EventHandler(priority = EventPriority.LOWEST)
    public void onLectern(PlayerInteractEvent event) {
        if (event.getAction() != Action.RIGHT_CLICK_BLOCK) return;
        Block block = event.getClickedBlock();
        if (block == null || block.getType() != Material.LECTERN) return;
        if (!(block.getState() instanceof Lectern)) return;
        Lectern lectern = (Lectern) block.getState();
        ItemStack book = lectern.getInventory().getItem(0);
        if (book == null || !(book.getItemMeta() instanceof BookMeta)) return;
        BookMeta meta = (BookMeta) book.getItemMeta();
        boolean changed = false;
        if (hasLookup(meta.getTitle())) {
            meta.setTitle(neutralise(meta.getTitle()));
            changed = true;
        }
        List<String> pages = new ArrayList<>(meta.getPages());
        for (int i = 0; i < pages.size(); i++) {
            if (hasLookup(pages.get(i))) {
                pages.set(i, neutralise(pages.get(i)));
                changed = true;
            }
        }
        if (changed) {
            meta.setPages(pages);
            book.setItemMeta(meta);
            lectern.getInventory().setItem(0, book);
            lectern.update();
            event.setCancelled(true); // don't open the raw view; re-click reads clean
        }
    }

    // 8) JOIN DISCLAIMER — inform each player, when they join, that lookup-bearing
    //    chat is only shown to themselves (the anti-grief behaviour of handler 1).
    //    Delivered a few seconds after join (via the scheduler) so it lands BELOW
    //    AuthMe's login prompt instead of being buried by it. Sent with
    //    sendRawMessage (not sendMessage) so overload resolution never has to
    //    touch the Spigot bungee BaseComponent overload — keeps the plugin
    //    compilable against a plain Paper API classpath.
    @EventHandler(priority = EventPriority.MONITOR)
    public void onJoin(PlayerJoinEvent event) {
        final Player player = event.getPlayer();
        getServer().getScheduler().runTaskLater(this, () -> {
            if (!player.isOnline()) return;
            player.sendRawMessage(ChatColor.LIGHT_PURPLE + "[PurpleCraft] " + ChatColor.YELLOW + "Heads up:");
            player.sendRawMessage(ChatColor.GRAY + "Pesan chat yang mengandung " + ChatColor.WHITE + "${...}"
                + ChatColor.GRAY + " hanya tampil ke kamu sendiri,");
            player.sendRawMessage(ChatColor.GRAY + "tidak ke player lain (anti-grief).");
        }, 60L); // ~3s after join
    }

    // 9) PVP — anti-grief: players may not damage each other (melee or projectile).
    //    server.properties already sets pvp=false; this is the belt-and-suspenders
    //    that also covers projectiles and survives an accidental pvp=true. Not a
    //    log4j filter — purely participant safety.
    @EventHandler(priority = EventPriority.LOWEST)
    public void onPvp(EntityDamageByEntityEvent event) {
        if (!(event.getEntity() instanceof Player)) return;
        Entity damager = event.getDamager();
        boolean fromPlayer = damager instanceof Player;
        if (!fromPlayer && damager instanceof Projectile) {
            ProjectileSource shooter = ((Projectile) damager).getShooter();
            fromPlayer = shooter instanceof Player;
        }
        if (fromPlayer) event.setCancelled(true);
    }
}
