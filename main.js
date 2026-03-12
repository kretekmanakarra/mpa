const { app, BrowserWindow } = require('electron');
const path = require('path');

function createWindow() {
    // Membuat jendela browser
    const win = new BrowserWindow({
        width: 800,
        height: 600,
        webPreferences: {
            nodeIntegration: true
        }
    });

    // Muat aplikasi PHP yang berjalan di localhost
    win.loadURL('http://localhost:8080');  // URL server PHP Anda

    // Buka alat pengembang jika diinginkan
    win.webContents.openDevTools();
}

app.whenReady().then(() => {
    createWindow();

    app.on('activate', () => {
        if (BrowserWindow.getAllWindows().length === 0) {
            createWindow();
        }
    });
});

app.on('window-all-closed', () => {
    if (process.platform !== 'darwin') {
        app.quit();
    }
});
