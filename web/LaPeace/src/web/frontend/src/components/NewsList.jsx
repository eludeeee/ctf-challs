import React, { useEffect, useState } from 'react'
import { api } from '../api/client.js'

export default function NewsList() {
  const [news, setNews] = useState([])
  useEffect(() => { api.news().then(setNews).catch(() => {}) }, [])
  return (
    <div className="panel news" id="news">
      <h3>News &amp; announcements</h3>
      {news.map(n => (
        <div className="item" key={n.id}>
          <div className="title">{n.title}</div>
          <div className="meta">{n.date} · {n.author}</div>
          <div className="body">{n.body}</div>
        </div>
      ))}
    </div>
  )
}
