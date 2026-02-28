-- database.sql
CREATE DATABASE IF NOT EXISTS zamluxy_addon;
USE zamluxy_addon;

CREATE TABLE IF NOT EXISTS items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    category ENUM('addon', 'texture', 'shader', 'skin', 'map') NOT NULL,
    image_url TEXT NOT NULL,
    download_url TEXT NOT NULL,
    is_popular BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    views INT DEFAULT 0
);

-- Sample data keren
INSERT INTO items (name, category, image_url, download_url, is_popular) VALUES
('Ultimate Realistic Addon v3.0', 'addon', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/realistic-addon', 1),
('HD PvP Texture Pack 64x', 'texture', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/hd-pvp', 1),
('RTX Shader Ultra v2.5', 'shader', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/rtx-shader', 1),
('Dragon Knight Skin Pack', 'skin', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/dragon-skin', 0),
('One Block Skyblock Map', 'map', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/oneblock-map', 1),
('God Weapons Addon', 'addon', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/god-weapons', 0),
('Faithful 32x Texture', 'texture', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/faithful-32x', 1),
('BSL Shaders', 'shader', 'https://images.unsplash.com/photo-1614292253382-4c8c5cba5e5b?w=300&h=200&fit=crop', 'https://download.example/bsl-shader', 1);