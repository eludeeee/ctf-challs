import React, { useEffect, useState } from 'react'
import { api } from '../api/client.js'

export default function VotersFeed() {
  const [voters, setVoters] = useState([])
  useEffect(() => { api.voters().then(setVoters).catch(() => {}) }, [])
  return (
    <div className="panel">
      <h3>Recent voters</h3>
      {voters.map((v, i) => (
        <div className="voter" key={i}>
          <span className="u">{v.user} <span className="muted">→ {v.server}</span></span>
          <span className="t">{v.when}</span>
        </div>
      ))}
    </div>
  )
}
