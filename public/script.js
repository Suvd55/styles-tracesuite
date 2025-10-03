async function fetchTrace() {
  const res = await fetch("https://us-central1-ets-3777.cloudfunctions.net/getGridTrace?grid=");
  const responseData = await res.json();

  const html = responseData.trace.map(name => {
    return `
      <div class="trace-block">
        <h3>${name.name}</h3>
        ${name.data.map(data => `
          <div class="trace">
            <strong>Paragraph:</strong> ${data.paragraph}<br>
            <strong>Author:</strong> ${data.author}<br>
            <strong>Source:</strong> ${data.source}<br>
            <strong>Yin:</strong> ${data.yin}<br>
            <strong>Yang:</strong> ${data.yang}<br>
            <strong>Date:</strong> ${new Date(data.date).toLocaleDateString()}<br>
          </div>
        `).join("")}
      </div>
    `;
  }).join("");

  document.getElementById("result").innerHTML = html;
}

async function loadTrace() {
  const res = await fetch("https://us-central1-ets-3777.cloudfunctions.net/getGridTrace?grid=");
  const responseData = await res.json();

  const html = responseData.trace.map(name => {
    return `
      <div class="trace-block">
        <h3>${name.name}</h3>
        ${name.data.map(data => `
          <div class="trace">
            <strong>Paragraph:</strong> ${data.paragraph}<br>
            <strong>Author:</strong> ${data.author}<br>
            <strong>Source:</strong> ${data.source}<br>
            <strong>Yin:</strong> ${data.yin}<br>
            <strong>Yang:</strong> ${data.yang}<br>
            <strong>Date:</strong> ${new Date(data.date).toLocaleDateString()}<br>
          </div>
        `).join("")}
      </div>
    `;
  }).join("");

  document.getElementById("trace-result").innerHTML = html;
}

async function fetchTrace() {
  const res = await fetch("...");
  const data = await res.json();

  const html = data.map(item => `
    <div>${item.name}</div>
  `).join("");

  document.getElementById("result").innerHTML = html; // ❌ html хувьсагч function-оос гадуур байвал алдаа гарна
}
async function fetchTrace() {
  const res = await fetch("...");
  const data = await res.json();

  const html = data.map(item => `
    <div>${item.name}</div>
  `).join("");

  document.getElementById("result").innerHTML = html; // ✅ function дотор
}
async function fetchTrace() {
  const res = await fetch("https://us-central1-meatly777.cloudfunctions.net/getQRTrace?id=meatly777-777001");
  const data = await res.json();

  const html = `
    <div class="trace-block">
      <h3>${data.product_name}</h3>
      <img src="${data.image_url}" width="300" />
      <p><strong>Гарал үүсэл:</strong> ${data.origin}</p>
      <p><strong>Баталгаажуулалт:</strong> ${data.certifications.join(", ")}</p>
      <p><strong>Үйлдвэрлэсэн:</strong> ${new Date(data.processing_date).toLocaleDateString()}</p>
      <p><strong>Хугацаа дуусах:</strong> ${new Date(data.expiry_date).toLocaleDateString()}</p>
    </div>
  `;

  document.getElementById("result").innerHTML = html;
}
app.get('/tracesuite', (req, res) => {
  res.status(200).json({ message: 'TraceSuite API is live!' });
});
// functions/index.js
const express = require('express');
const app = express();

app.get('/traceSuite', (req, res) => {
  res.status(200).json({ message: 'TraceSuite API is live!' });
});

app.listen(3000, () => console.log('Server running on port 3000'));

{
  "hosting": {
    "public": "public",
    "rewrites": [
      {
        "source": "/traceSuite",
        "destination": "/preview.php"
      }
    ]
  }
}
