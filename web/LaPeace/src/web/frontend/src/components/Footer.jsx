import React from 'react'
export default function Footer() {
  return (
    <footer className="site"><div className="container">
      <div className="cols">
        <div>
          <div className="logo" style={{ marginBottom: 12 }}><span className="cube" />PurpleCraft</div>
          <p className="muted small">The largest purple-themed Minecraft server list. Vote daily,
            earn crates, and help your favourite servers climb the ranks.</p>
        </div>
        <div>
          <h4>Network</h4>
          <a href="#">Server list</a><a href="#">Top voted</a><a href="#">New servers</a><a href="#">Add your server</a>
        </div>
        <div>
          <h4>Community</h4>
          <a href="#">Discord</a><a href="#">Forums</a><a href="#">Wiki</a><a href="#">Store</a>
        </div>
        <div>
          <h4>Legal</h4>
          <a href="#">Terms</a><a href="#">Privacy</a><a href="#">Rules</a><a href="#">Contact</a>
        </div>
      </div>
      <div className="bottom">
        <span>© 2026 PurpleCraft. Not affiliated with Mojang or Microsoft.</span>
        <span>Made with 💜 by the community</span>
      </div>
    </div></footer>
  )
}
