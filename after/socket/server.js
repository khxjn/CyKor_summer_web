const http = require('http');
const crypto = require('crypto');
const clients = new Set();

const frame = data => {
  data = Buffer.from(data);
  const head = data.length < 126 ? Buffer.from([129, data.length])
    : data.length < 65536 ? Buffer.from([129, 126, data.length >> 8, data.length & 255])
    : (() => { const b = Buffer.alloc(10); b[0] = 129; b[1] = 127; b.writeBigUInt64BE(BigInt(data.length), 2); return b; })();
  return Buffer.concat([head, data]);
};

http.createServer().on('upgrade', (req, socket) => {
  const key = crypto.createHash('sha1').update(req.headers['sec-websocket-key'] + '258EAFA5-E914-47DA-95CA-C5AB0DC85B11').digest('base64');
  socket.write(`HTTP/1.1 101 Switching Protocols\r\nUpgrade: websocket\r\nConnection: Upgrade\r\nSec-WebSocket-Accept: ${key}\r\n\r\n`);
  clients.add(socket);
  let buffer = Buffer.alloc(0);
  let parts = [];
  socket.on('data', chunk => {
    buffer = Buffer.concat([buffer, chunk]);
    while (buffer.length >= 6) {
      let length = buffer[1] & 127, offset = 2;
      if (length === 126) { if (buffer.length < 8) return; length = buffer.readUInt16BE(2); offset = 4; }
      if (length === 127) { if (buffer.length < 14) return; length = Number(buffer.readBigUInt64BE(2)); offset = 10; }
      if (buffer.length < offset + 4 + length) return;
      const mask = buffer.subarray(offset, offset + 4);
      const data = buffer.subarray(offset + 4, offset + 4 + length);
      for (let i = 0; i < data.length; i++) data[i] ^= mask[i % 4];
      const opcode = buffer[0] & 15;
      if (opcode === 1) parts = [Buffer.from(data)];
      if (opcode === 0) parts.push(Buffer.from(data));
      if ((buffer[0] & 128) && parts.length) {
        const message = Buffer.concat(parts);
        clients.forEach(client => client.write(frame(message)));
        parts = [];
      }
      buffer = buffer.subarray(offset + 4 + length);
    }
  });
  socket.on('close', () => clients.delete(socket));
  socket.on('error', () => clients.delete(socket));
}).listen(8081);
