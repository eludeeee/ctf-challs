import React from 'react'
export default function DiscordWidget() {
  return (
    <div className="panel">
      <h3>Community</h3>
      <div className="discord">
        <span className="dot" />
        <div>
          <div style={{ fontWeight: 700, fontSize: 13 }}>PurpleCraft Discord</div>
          <div className="muted small">4,182 members online</div>
        </div>
      </div>
      <a className="btn ghost sm" href="#" style={{ display: 'block', textAlign: 'center', marginTop: 14 }}>Join server</a>
    </div>
  )
}
