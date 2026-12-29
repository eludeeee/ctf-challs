import React, { useEffect, useState } from 'react'
import { Link, useNavigate } from 'react-router-dom'
import { api } from '../api/client.js'

export default function Navbar() {
  const [user, setUser] = useState(null)
  const nav = useNavigate()
  useEffect(() => { api.me().then(r => setUser(r.username)).catch(() => setUser(null)) }, [])
  const logout = async () => { try { await api.logout() } catch {} ; setUser(null); nav('/') }
  return (
    <nav className="nav"><div className="container inner">
      <Link to="/" className="logo"><span className="cube" />PurpleCraft</Link>
      <div className="nav-links">
        <Link to="/">Leaderboard</Link>
        <a href="#news">News</a>
        <a href="#faq">FAQ</a>
        {user
          ? (<>
              <Link to="/dashboard">Dashboard</Link>
              <button className="btn ghost sm" onClick={logout}>Logout</button>
            </>)
          : (<>
              <Link to="/login">Login</Link>
              <Link to="/register" className="btn sm">Register</Link>
            </>)}
      </div>
    </div></nav>
  )
}
