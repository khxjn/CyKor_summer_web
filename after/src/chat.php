<?php
session_start();
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit;
}
?>
<!doctype html>
<meta charset="utf-8">
<h1>Chat</h1>
<div id="messages"></div>
<input id="text" placeholder="Message">
<input id="url" placeholder="URL">
<input id="file" type="file">
<button id="send">Send</button>
<a href="index.php">Main</a>
<script>
const ws = new WebSocket(`ws://${location.hostname}:8081`);
const user = <?= json_encode($_SESSION['username']) ?>;
const messages = document.querySelector('#messages');

ws.onmessage = event => {
    const m = JSON.parse(event.data);
    const row = document.createElement('div');
    row.append(`${m.user}: ${m.text || ''} `);
    if (m.data) {
        const item = document.createElement(m.type.startsWith('image/') ? 'img' : 'a');
        item.src = item.href = m.data;
        item.textContent = m.name;
        item.download = m.name;
        item.width = 200;
        row.append(item);
    }
    if (m.url) {
        const link = document.createElement('a');
        link.href = m.url;
        link.textContent = m.preview || m.url;
        row.append(link);
    }
    messages.append(row);
};

document.querySelector('#send').onclick = async () => {
    const text = document.querySelector('#text');
    const url = document.querySelector('#url');
    const file = document.querySelector('#file').files[0];
    const message = { user, text: text.value, url: url.value };
    if (url.value) message.preview = await fetch(`preview.php?url=${encodeURIComponent(url.value)}`).then(r => r.text());
    if (file) {
        message.name = file.name;
        message.type = file.type || 'application/octet-stream';
        message.data = await new Promise(resolve => {
            const reader = new FileReader();
            reader.onload = () => resolve(reader.result);
            reader.readAsDataURL(file);
        });
    }
    ws.send(JSON.stringify(message));
    text.value = url.value = '';
    document.querySelector('#file').value = '';
};
</script>
