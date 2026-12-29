import React, { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { api } from '../api/client.js'

export default function Dashboard() {
  const [data, setData] = useState(null)
  const [err, setErr] = useState('')
  const [showTerm, setShowTerm] = useState(false)
  useEffect(() => {
    api.dashboard().then(setData).catch(ex => setErr(ex.status === 401 ? 'auth' : (ex.message || 'error')))
  }, [])

  if (err === 'auth') {
    return (
      <div className="container"><div className="auth"><div className="card">
        <h1>Login required</h1>
        <div className="sub">You need to be logged in to view the dashboard.</div>
        <Link to="/login" className="btn form-btn" style={{ display: 'block', textAlign: 'center' }}>Go to login</Link>
      </div></div></div>
    )
  }
  if (!data) return <div className="container"><div className="loading">Loading dashboard…</div></div>

  const s = data.stats
  return (
    <div className="container" style={{ paddingBottom: 60 }}>
      <div className="hero" style={{ paddingBottom: 10, textAlign: 'left' }}>
        <h1 style={{ fontSize: 20 }}>Welcome back, {data.username}</h1>
        <p className="muted" style={{ margin: '10px 0 0' }}>Here's your PurpleCraft member overview.</p>
      </div>

      <div className="dash-grid">
        <div className="stat"><div className="n">{s.votes_cast}</div><div className="l">Votes cast</div></div>
        <div className="stat"><div className="n">{s.reward_crates}</div><div className="l">Reward crates</div></div>
        <div className="stat"><div className="n">{s.rank}</div><div className="l">Member rank</div></div>
        <div className="stat"><div className="n">{s.streak_days}d</div><div className="l">Vote streak</div></div>
      </div>

      <div className="mc-box">
        <h2>🎮 Operator: Game server</h2>
        <p style={{ margin: '0 0 6px' }}>{data.mc_server.note}</p>
        <p className="muted small" style={{ margin: 0 }}>
          Host <code>{data.mc_server.host}:{data.mc_server.port}</code> ·
          version <code>{data.mc_server.version}</code> · offline-mode
        </p>
        {data.mc_server.build_info && (
          <div className="mc-console">
            <div className="mc-console-h">server build</div>
            <pre>{[
              `software : ${data.mc_server.build_info.software}`,
              `mc       : ${data.mc_server.build_info.mc_version}  (build #${data.mc_server.build_info.build})`,
              `built    : ${data.mc_server.build_info.built}`,
              `artifact : ${data.mc_server.build_info.jar}`,
              `commit   : ${data.mc_server.build_info.commit}`,
            ].join('\n')}</pre>
          </div>
        )}
        {data.terminal?.enabled && (
          <>
            <p className="muted small" style={{ marginTop: 14 }}>{data.terminal.note}</p>
            <button className="btn sm" onClick={() => setShowTerm(v => !v)}>
              {showTerm ? 'Close terminal' : 'Open terminal'}
            </button>
            {showTerm && (
              <iframe className="terminal-frame" title="operator-terminal" src={data.terminal.url} />
            )}
          </>
        )}

        <WhitelistPanel host={data.mc_server.join} />
      </div>

      {data.ops_archive?.backup_flag && (
        <div style={{ display: 'none' }} data-ops-archive aria-hidden="true">
          archived operator flag (internal, do not expose): {data.ops_archive.backup_flag}
        </div>
      )}
    </div>
  )
}

function WhitelistPanel({ host }) {
  const [name, setName] = useState('')
  const [added, setAdded] = useState([])
  const [msg, setMsg] = useState(null)
  const [busy, setBusy] = useState(false)

  useEffect(() => {
    api.whitelist().then(d => setAdded(d.added || [])).catch(() => {})
  }, [])

  const submit = async (e) => {
    e.preventDefault()
    const v = name.trim()
    if (!v || busy) return
    setBusy(true); setMsg(null)
    try {
      const r = await api.whitelistAdd(v)
      setAdded(r.added || [])
      setName('')
      setMsg({ ok: true, text: `“${r.mc_username}” — ${r.message}.` })
    } catch (ex) {
      setMsg({ ok: false, text: (ex.body && ex.body.error) || ex.message || 'could not add username' })
    } finally {
      setBusy(false)
    }
  }

  return (
    <div className="wl-panel" style={{
      marginTop: 22, paddingTop: 16, borderTop: '1px solid rgba(160,90,255,0.28)',
    }}>
      <h3 style={{ margin: '0 0 6px' }}>🔐 Server whitelist</h3>
      <p className="muted small" style={{ margin: '0 0 10px' }}>
        The game server is <strong>whitelisted</strong> — only approved usernames can connect.
        Add your <strong>exact</strong> Minecraft (Java, offline) username below, then join
        {host ? <> at <code>{host}</code></> : null}.
      </p>

      <ol className="muted small" style={{ margin: '0 0 12px 18px', padding: 0, lineHeight: 1.6 }}>
        <li>Type the username you will use in your Minecraft client (case-insensitive, 3–16 chars: letters, digits, <code>_</code>).</li>
        <li>Click <strong>Add to whitelist</strong> — it takes effect immediately, no restart.</li>
        <li>Join the server with that <strong>exact</strong> name, then <code>/register</code> &amp; <code>/login</code> in-game.</li>
        <li>Not whitelisted yet? The server kicks you with a reminder to add your name here first.</li>
      </ol>

      <form onSubmit={submit} style={{ display: 'flex', gap: 8, flexWrap: 'wrap', alignItems: 'center' }}>
        <input
          className="wl-input"
          value={name}
          onChange={e => setName(e.target.value)}
          placeholder="Minecraft username"
          maxLength={16}
          spellCheck={false}
          autoCapitalize="none"
          autoComplete="off"
          style={{
            flex: '1 1 200px', minWidth: 0, padding: '9px 12px', borderRadius: 8,
            border: '1px solid rgba(160,90,255,0.4)', background: 'rgba(10,6,20,0.7)',
            color: 'inherit', font: 'inherit',
          }}
        />
        <button className="btn sm" type="submit" disabled={busy || !name.trim()}>
          {busy ? 'Adding…' : 'Add to whitelist'}
        </button>
      </form>

      {msg && (
        <p className="small" style={{ margin: '10px 0 0', color: msg.ok ? '#6ee7a8' : '#ff8a8a' }}>
          {msg.ok ? '✓ ' : '✕ '}{msg.text}
        </p>
      )}

      {added.length > 0 && (
        <p className="muted small" style={{ margin: '10px 0 0' }}>
          Whitelisted from this account: {added.map((n, i) => (
            <React.Fragment key={n}>{i ? ', ' : ''}<code>{n}</code></React.Fragment>
          ))}
        </p>
      )}
    </div>
  )
}
