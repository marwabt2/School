const qrcode = require('qrcode-terminal');
const { Client, LocalAuth } = require('whatsapp-web.js');
const express = require('express');
const http = require('http');
const { Server } = require('socket.io');

const app = express();
app.use(express.json());
const server = http.createServer(app);
const io = new Server(server, { cors: { origin: "*" } });

// WhatsApp client
const client = new Client({ authStrategy: new LocalAuth() });

client.on('qr', qr => {
    qrcode.generate(qr, { small: true });
    console.log("Scan QR code with your phone");
});

client.on('ready', () => {
    console.log('WhatsApp client ready!');
});

// HTTP endpoint
app.post('/send_otp', async (req, res) => {
    const { phone, otp } = req.body;
    try {
        const number = phone.includes('@c.us') ? phone : phone + '@c.us';
        await client.sendMessage(number, `Your OTP is: ${otp}`);
        res.json({ success: true });
    } catch (err) {
        console.error(err);
        res.status(500).json({ success: false, error: err.message });
    }
});

client.initialize();
server.listen(3000, () => console.log('Node server running on port 3000'));