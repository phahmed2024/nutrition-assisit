
import wppconnect from '@wppconnect-team/wppconnect';
import express from 'express';

const app = express();
app.use(express.json());

let whatsappClient = null;

// API homepage
app.get('/', (req, res) => {
    res.send('WhatsApp API is running.');
});

// Check whether WhatsApp is ready
app.get('/status', async (req, res) => {
    try {
        if (!whatsappClient) {
            return res.status(503).json({
                success: false,
                ready: false,
                message: 'WhatsApp client has not initialized.',
            });
        }

        const ready = await whatsappClient.isMainReady();
        const state = await whatsappClient.getConnectionState();

        return res.status(ready ? 200 : 503).json({
            success: ready,
            ready,
            state,
        });
    } catch (error) {
        console.error('Status check failed:', error.message);

        return res.status(503).json({
            success: false,
            ready: false,
            message: 'Could not verify WhatsApp readiness.',
        });
    }
});

// Initialize WhatsApp
wppconnect
    .create({
        session: 'my-session',
        catchQR: (base64Qr, asciiQR) => {
            console.log(asciiQR);
        },
        statusFind: (status) => {
            console.log('WhatsApp status:', status);
        },
    })
    .then((client) => {
        whatsappClient = client;
        start(client);
        console.log('WhatsApp client initialized.');
    })
    .catch((error) => {
        console.error('WPPConnect initialization failed:', error);
    });

// Handle incoming messages
function start(client) {
    client.onMessage(async (message) => {
        try {
            if (typeof message.body !== 'string') return;

            if (message.body.trim().toLowerCase() === 'hello') {
                await client.sendText(
                    message.from,
                    'Hello! WhatsApp is working.'
                );
            }
        } catch (error) {
            console.error('Incoming message error:', error);
        }
    });
}

// Send a WhatsApp message from Laravel
app.post('/send-message', async (req, res) => {
    try {
        if (!whatsappClient) {
            return res.status(503).json({
                success: false,
                message: 'WhatsApp client is not initialized.',
            });
        }

        const { phone, message } = req.body;

        if (
            typeof phone !== 'string' ||
            !/^\d{10,15}$/.test(phone) ||
            typeof message !== 'string' ||
            !message.trim()
        ) {
            return res.status(422).json({
                success: false,
                message: 'A valid phone number and message are required.',
            });
        }

        const ready = await whatsappClient.isMainReady();

        if (!ready) {
            return res.status(503).json({
                success: false,
                message: 'WhatsApp is still initializing.',
            });
        }

        await whatsappClient.sendText(`${phone}@c.us`, message);

        return res.json({
            success: true,
            message: 'WhatsApp message sent.',
        });
    } catch (error) {
        console.error('Failed to send WhatsApp message:', error);

        return res.status(500).json({
            success: false,
            message: 'Failed to send WhatsApp message.',
        });
    }
});

// Start the API server
app.listen(3000, '127.0.0.1', () => {
    console.log('WhatsApp API listening on http://127.0.0.1:3000');
});
