import React, { useState } from 'react'
import { api } from '../api/client.js'

export default function ServerCard({ s }) {
  const [votes, setVotes] = useState(s.votes)
  const [voted, setVoted] = useState(false)
  const vote = async () => {
    setVoted(true); setVotes(v => v + 1)
    try { await api.vote(s.id) } catch {}
  }
  return (
    <div className="server">
      <div className="rank">#{s.leaderboard_rank}</div>
      <div className="banner" style={{ background: s.banner }} />
      <div className="body">
        <div className="row1">
          <span className="name">{s.name}</span>
          <span className={'badge ' + s.rank}>Rank {s.rank}</span>
          <span className="badge online">● {s.players_online.toLocaleString()} online</span>
          <span className="badge">{s.version}</span>
        </div>
        <div className="tags">
          {s.tags.map(t => <span className="tag" key={t}>{t}</span>)}
          <span className="tag">{s.country}</span>
          <span className="tag">uptime {s.uptime}%</span>
        </div>
        <div className="ip">{s.ip}</div>
      </div>
      <div className="side">
        <div className="votes">{votes.toLocaleString()}<small>votes</small></div>
        <button className="btn sm" onClick={vote} disabled={voted}>{voted ? 'Voted ✓' : 'Vote'}</button>
      </div>
    </div>
  )
}
