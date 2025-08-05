CREATE DATABASE IF NOT EXISTS game_showcase;
USE game_showcase;

CREATE TABLE games (
  id INT AUTO_INCREMENT PRIMARY KEY,
  slug VARCHAR(255) NOT NULL UNIQUE,
  name VARCHAR(255) NOT NULL, 
  description TEXT,
  released DATE,
  poster VARCHAR(255) DEFAULT '/images/game.jpg',
  rating FLOAT DEFAULT 0.0 
);

INSERT INTO games (slug, name, description, released, poster, rating) VALUES
('elden-ring', 'Elden Ring', 'Action RPG from FromSoftware', '2022-02-25', '/images/elden_ring.jpg', 9.5),
('hollow-knight', 'Hollow Knight', 'Metroidvania adventure', '2017-02-24', '/images/hollow_knight.jpg', 9.0),
('stardew-valley', 'Stardew Valley', 'Farming simulation RPG', '2016-02-26', '/images/stardew.jpg', 8.5),
('celeste', 'Celeste', 'Platformer about climbing a mountain', '2018-01-25', '/images/celeste.jpg', 9.0),
('hades', 'Hades', 'Roguelike dungeon crawler', '2020-09-17', '/images/hades.jpg', 9.2),
('dead-cells', 'Dead Cells', 'Roguelike-metroidvania', '2018-08-07', '/images/dead_cells.jpg', 8.7),
('cuphead', 'Cuphead', 'Run and gun platformer', '2017-09-29', '/images/cuphead.jpg', 8.8),
('undertale', 'Undertale', 'Role-playing game', '2015-09-15', '/images/undertale.jpg', 8.9),
('ori', 'Ori and the Blind Forest', 'Platform-adventure', '2015-03-11', '/images/ori.jpg', 8.7),
('disco-elysium', 'Disco Elysium', 'Role-playing detective game', '2019-10-15', '/images/disco.jpg', 9.1);