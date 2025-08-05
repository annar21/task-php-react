import React from 'react';
import { BrowserRouter as Router, Routes, Route } from 'react-router-dom';
import GameList from './GameList';
import GameDetail from './GameDetail';

const App = () => {
  return (
    <Router>
      <Routes>
        <Route path="/" element={<GameList />} />
        <Route path="/game/:slug" element={<GameDetail />} />
      </Routes>
    </Router>
  );
};

export default App;
