import React, { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { api } from '../api/client.js'
import ServerCard from '../components/ServerCard.jsx'
import VotersFeed from '../components/VotersFeed.jsx'
import NewsList from '../components/NewsList.jsx'
import DiscordWidget from '../components/DiscordWidget.jsx'
import RewardsBlurb from '../components/RewardsBlurb.jsx'
import FAQ from '../components/FAQ.jsx'

export default function Landing() {
  const [servers, setServers] = useState([])
  const [stats, setStats] = useState(null)
  const [loading, setLoading] = useState(true)
  const [q, setQ] = useState('')
  const [results, setResults] = useState(null)
  const [serr, setSerr] = useState('')
  useEffect(() => {
    api.servers().then(s => { setServers(s); setLoading(false) }).catch(() => setLoading(false))
    api.stats().then(setStats).catch(() => {})
  }, [])

  const doSearch = async (e) => {
    if (e) e.preventDefault()
    setSerr('')
    if (!q.trim()) { setResults(null); return }
    try {
      const r = await api.searchServers(q)
      setResults(r.results || [])
    } catch (err) {
      setSerr(err.body?.error || err.message)
      setResults([])
    }
  }
  return (
    <>
      <section className="hero"><div className="container">
        <h1>Vote for the best Minecraft servers</h1>
        <p>Discover top-ranked survival, skyblock, bedwars and factions servers. Vote daily,
           earn reward crates, and help your favourites reach #1 on the PurpleCraft leaderboard.</p>
        <div className="cta">
          <a href="#leaderboard" className="btn">Browse servers</a>
          <Link to="/register" className="btn ghost">Create account</Link>
        </div>
        {stats && (
          <div className="statbar">
            <div className="stat"><div className="n">{stats.total_servers}</div><div className="l">Servers</div></div>
            <div className="stat"><div className="n">{stats.players_online.toLocaleString()}</div><div className="l">Players online</div></div>
            <div className="stat"><div className="n">{stats.total_votes.toLocaleString()}</div><div className="l">Votes cast</div></div>
          </div>
        )}
      </div></section>

      <div className="container" id="leaderboard">
        <div className="grid">
          <div>
            <div className="section-title">
              <h2>Top servers</h2>
              <span className="muted small">Updated live · vote to climb</span>
            </div>
            <form className="server-search" onSubmit={doSearch}>
              <input type="text" value={q} onChange={e => setQ(e.target.value)}
                     placeholder="Search servers by name…" aria-label="Search servers" />
              <button type="submit" className="btn sm">Search</button>
              {results !== null && (
                <button type="button" className="btn ghost sm"
                        onClick={() => { setQ(''); setResults(null); setSerr('') }}>Clear</button>
              )}
            </form>
            {serr && <div className="msg err" style={{ marginBottom: 14 }}>{serr}</div>}
            {results !== null ? (
              <div className="search-results">
                <div className="muted small" style={{ marginBottom: 10 }}>
                  {results.length} result(s) for “{q}”
                </div>
                {results.map((r, i) => (
                  <div className="sresult" key={i}>
                    <span className="sname">{r.name}</span>
                    <span className="sip">{r.ip}</span>
                    <span className="svotes">{r.votes} votes</span>
                  </div>
                ))}
              </div>
            ) : (
              loading
                ? <div className="loading">Loading leaderboard…</div>
                : servers.map(s => <ServerCard key={s.id} s={s} />)
            )}
          </div>
          <aside>
            <VotersFeed />
            <RewardsBlurb />
            <DiscordWidget />
            <NewsList />
          </aside>
        </div>
        <FAQ />
      </div>
    </>
  )
}
