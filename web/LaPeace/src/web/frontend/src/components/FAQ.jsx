import React from 'react'
const items = [
  ['How do I vote?', 'Click the Vote button on any server card. You can vote once every 24 hours per server, and every vote helps that server climb the leaderboard.'],
  ['Do I need an account to vote?', 'No — anyone can vote. An account is only needed to track your rewards, streaks, and to access member tools.'],
  ['How are ranks calculated?', 'Ranks (S/A/B/C) are based on a rolling 30-day weighted vote total, uptime, and player activity.'],
  ['How do I add my server?', 'Registered members can submit a server from their dashboard. New listings are reviewed within 24 hours.'],
  ['What do I get for voting?', 'Reward crates, streak bonuses, and entries into weekly giveaways. Vote rewards double every weekend.'],
]
export default function FAQ() {
  return (
    <div className="faq" id="faq">
      <div className="section-title"><h2>Frequently asked questions</h2></div>
      {items.map(([q, a], i) => (
        <details key={i}><summary>{q}</summary><p>{a}</p></details>
      ))}
    </div>
  )
}
