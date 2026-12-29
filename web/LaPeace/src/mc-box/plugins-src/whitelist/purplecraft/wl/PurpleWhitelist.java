package purplecraft.wl;

import java.io.IOException;
import java.nio.charset.StandardCharsets;
import java.nio.file.Files;
import java.nio.file.Path;
import java.nio.file.Paths;
import java.util.HashSet;
import java.util.List;
import java.util.Locale;
import java.util.Set;

import org.bukkit.event.EventHandler;
import org.bukkit.event.EventPriority;
import org.bukkit.event.Listener;
import org.bukkit.event.player.AsyncPlayerPreLoginEvent;
import org.bukkit.plugin.java.JavaPlugin;

/**
 * PurpleWhitelist — a file-backed join gate.
 *
 * Only usernames present in the shared allow-file (one name per line) may join;
 * everyone else is kicked at pre-login. The allow-file is written by the voting
 * site (the dashboard "Server whitelist" panel) via a docker volume shared with
 * this container, so an add takes effect on the very next join — no reload, no
 * RCON, no extra network port (which would otherwise be reachable by the
 * player-controlled foothold containers on the same net).
 *
 * The file is read fresh on each pre-login (a rare event), so edits are live.
 * Names in WHITELIST_ALWAYS (default: the op `eludeee`) bypass the gate so the
 * admin can never lock themselves out. Matching is case-insensitive.
 *
 * Fail-closed by design: a missing/empty allow-file means only the always-list
 * can join. The Log4Shell chain is untouched — this only decides WHO connects.
 */
public final class PurpleWhitelist extends JavaPlugin implements Listener {

    private Path allowFile;
    private final Set<String> always = new HashSet<>();

    @Override
    public void onEnable() {
        String f = System.getenv("WHITELIST_FILE");
        allowFile = Paths.get(f != null && !f.isEmpty() ? f : "/opt/mcbox/whitelist/allow.txt");

        String a = System.getenv("WHITELIST_ALWAYS");
        for (String n : (a != null && !a.isEmpty() ? a : "eludeee").split("[,\\s]+")) {
            if (!n.isEmpty()) always.add(n.toLowerCase(Locale.ROOT));
        }

        getServer().getPluginManager().registerEvents(this, this);
        getLogger().info("PurpleWhitelist enabled; gate file = " + allowFile
                + " ; always-allow = " + always);
    }

    @EventHandler(priority = EventPriority.HIGH)
    public void onPreLogin(AsyncPlayerPreLoginEvent event) {
        String name = event.getName();
        if (name == null) {
            return;
        }
        String key = name.toLowerCase(Locale.ROOT);
        if (always.contains(key) || isAllowed(key)) {
            return; // whitelisted (or an always-allowed op) — let them in.
        }
        event.disallow(
                AsyncPlayerPreLoginEvent.Result.KICK_WHITELIST,
                "§cYou are not whitelisted on PurpleCraft.\n"
                        + "§fAdd your EXACT username on the dashboard\n"
                        + "§f(Operator panel → Server whitelist), then rejoin.");
    }

    /** True iff {@code key} (already lower-cased) is a non-comment line in the allow-file. */
    private boolean isAllowed(String key) {
        try {
            List<String> lines = Files.readAllLines(allowFile, StandardCharsets.UTF_8);
            for (String line : lines) {
                String t = line.trim();
                if (t.isEmpty() || t.charAt(0) == '#') {
                    continue;
                }
                if (t.toLowerCase(Locale.ROOT).equals(key)) {
                    return true;
                }
            }
        } catch (IOException ignored) {
            // File absent/unreadable -> treat as empty allow-list (fail closed).
        }
        return false;
    }
}
