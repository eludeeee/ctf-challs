import React, { useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api/client.js'

export default function Login() {
  const [username, setU] = useState('')
  const [password, setP] = useState('')
  const [err, setErr] = useState('')
  const [busy, setBusy] = useState(false)
  const nav = useNavigate()
  const submit = async (e) => {
    e.preventDefault(); setErr(''); setBusy(true)
    try { await api.login({ username, password }); nav('/dashboard') }
    catch (ex) { setErr(ex.message || 'Login failed') }
    finally { setBusy(false) }
  }
  return (
    <div className="container"><div className="auth"><div className="card">
      <h1>Welcome back</h1>
      <div className="sub">Log in to access your dashboard and member tools.</div>
      <form onSubmit={submit}>
        <label>Username</label>
        <input value={username} onChange={e => setU(e.target.value)} autoFocus />
        <label>Password</label>
        <input type="password" value={password} onChange={e => setP(e.target.value)} />
        {err && <div className="msg err">{err}</div>}
        <button className="btn form-btn" disabled={busy}>{busy ? 'Logging in…' : 'Log in'}</button>
      </form>
      <div className="switch">No account? <Link to="/register">Register with an invite token</Link></div>
    </div></div></div>
  )
}
