import React, { useEffect, useState } from 'react';
import { useParams, Link } from 'react-router-dom';

const API_BASE = 'http://localhost:8000';

export default function GameDetail() {
  const { slug } = useParams();
  const [game, setGame] = useState(null);

  useEffect(() => {
    fetch(`${API_BASE}/game/${slug}`, {
      headers: { Authorization: 'Basic secret_token' }
    })
      .then(res => res.json())
      .then(setGame);
  }, [slug]);

  if (!game) return <div className="container">Загрузка...</div>;
  if (game.error) return <div className="container">{game.error}</div>;

  return (
    <div className="container">
      <Link to="/" style={{ marginBottom: 16, display: 'inline-block' }}>← Назад</Link>
      <div className="detail">
        <img src={game.poster} alt={game.name} className="poster-large" />
        <div className="detail-info">
          <h1>{game.name}</h1>
          <div className="rating">★ {game.rating}</div>
          <div>Дата релиза: {game.released}</div>
          <p style={{ marginTop: 16 }}>{game.description}</p>
        </div>
      </div>
    </div>
  );
}