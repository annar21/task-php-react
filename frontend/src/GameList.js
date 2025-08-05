import React, { useEffect, useState } from 'react';
import { useNavigate } from 'react-router-dom';

const API_BASE = 'http://localhost:8000';

export default function GameList() {
  const [games, setGames] = useState([]);
  const [sort, setSort] = useState('desc');
  const navigate = useNavigate();

  useEffect(() => {
    fetch(`${API_BASE}/games`, {
      headers: { Authorization: 'Basic secret_token' }
    })
      .then(res => res.json())
      .then(setGames)
      .catch(err => {
        console.error('Ошибка при загрузке игр:', err);
        setGames([]);
      });
  }, []);

  const sortedGames = [...games].sort((a, b) =>
    sort === 'desc' ? b.rating - a.rating : a.rating - b.rating
  );

  return (
    <div className="container">
      <h1>Каталог игр</h1>
      <div style={{ marginBottom: 16 }}>
        <label>Сортировать по рейтингу: </label>
        <select value={sort} onChange={e => setSort(e.target.value)}>
          <option value="desc">По убыванию</option>
          <option value="asc">По возрастанию</option>
        </select>
      </div>
      <div className="grid">
        {sortedGames.map(game => (
          <div
            key={game.slug}
            className="card"
            onClick={() => navigate(`/game/${game.slug}`)}
          >
            <img src={game.poster} alt={game.name} className="poster" />
            <div className="info">
              <h2>{game.name}</h2>
              <div className="rating">★ {game.rating}</div>
            </div>
          </div>
        ))}
      </div>
    </div>
  );
}