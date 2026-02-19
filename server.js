import 'dotenv/config'
import express from 'express';
import cors from 'cors';
import bodyParser from 'body-parser';
import { GoogleGenerativeAI } from '@google/generative-ai';

const app = express();
app.use(cors());
app.use(bodyParser.json());

const apiKey = process.env.GEMINI_API_KEY;
const genAI = new GoogleGenerativeAI(apiKey);
// console.log('API Key:', process.env.GEMINI_API_KEY ? 'Loaded' : 'Missing');

const model = genAI.getGenerativeModel({ model: "gemini-2.5-flash" });

app.get('/api/models', async (req, res) => {
    try {
        const models = await genAI.listModels();
        res.json(models.map(m => m.name));
    } catch (err) {
        console.error('Error listing models:', err);
        res.status(500).json({ error: 'Failed to list models. Check your API key and console.' });
    }
});

app.post('/api/chat', async (req, res) => {
    const { message } = req.body;
    if (!message) {
        return res.status(400).json({ reply: 'Message is required.' });
    }

    try {
        const result = await model.generateContent(message);
        const response = await result.response;
        const text = response.text();
        res.json({ reply: text });
    } catch (err) {
        console.error('Error generating content:', err);
        res.status(500).json({ reply: 'Sorry, I couldn\'t process your request. Please try again.' });
    }
});

app.listen(8000, () => console.log('Server running on http://localhost:8000'));