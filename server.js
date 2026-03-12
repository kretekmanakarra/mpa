// File: server.js
const express = require('express');
const http = require('http');
const { Server } = require('socket.io');
const cors = require('cors');

const app = express();
app.use(cors());

const server = http.createServer(app);
const io = new Server(server, {
    cors: {
        origin: "*", // Izinkan koneksi dari PHP Anda
        methods: ["GET", "POST"]
    }
});

// Menyimpan data room sementara di memori server
const activeRooms = {};

io.on('connection', (socket) => {
    console.log(`User terkoneksi: ${socket.id}`);

    // 1. Casis Masuk ke Room
    socket.on('join_room', (data) => {
        const { roomCode, userId, userName } = data;
        socket.join(roomCode);
        
        if (!activeRooms[roomCode]) {
            activeRooms[roomCode] = { players: {} };
        }
        activeRooms[roomCode].players[userId] = { id: socket.id, name: userName, score: 0, progress: 0 };

        console.log(`${userName} bergabung ke room ${roomCode}`);
        
        // Jika ada 2 orang, kirim sinyal "MULAI!"
        const playersInRoom = Object.keys(activeRooms[roomCode].players);
        if (playersInRoom.length === 2) {
            io.to(roomCode).emit('game_ready', { message: 'Lawan ditemukan! Game dimulai.' });
        }
    });

    // 2. Casis Mengirim Update Skor/Progress
    socket.on('send_progress', (data) => {
        const { roomCode, userId, score, answered } = data;
        
        // Broadcast ke semua orang di room tersebut KECUALI yang mengirim
        socket.to(roomCode).emit('enemy_progress_update', {
            enemyId: userId,
            enemyScore: score,
            enemyAnswered: answered
        });
    });

    // 3. Casis Putus Koneksi
    socket.on('disconnect', () => {
        console.log(`User terputus: ${socket.id}`);
        // Logika untuk menangani pemain yang tiba-tiba keluar (WO) bisa ditambahkan di sini
    });
});

const PORT = 3000;
server.listen(PORT, () => {
    console.log(`Server Socket.io Battle berjalan di Port ${PORT}`);
});