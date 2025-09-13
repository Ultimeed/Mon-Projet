<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>MediConnect - Préconsultation IA</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body { background:#f8f9fa; }
    .chat-box {
      max-width: 600px;
      margin: 100px auto;
      background: #fff;
      border-radius: 8px;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
      padding: 20px;
    }
    .chat-message {
      margin: 10px 0;
      padding: 10px 15px;
      border-radius: 15px;
      max-width: 80%;
    }
    .bot { background: #e9ecef; text-align: left; }
    .user { background: #0d6efd; color: white; text-align: right; margin-left:auto; }
  </style>
</head>
<body>

<div class="chat-box">
  <h5 class="fw-bold">Assistant médical IA 🤖</h5>
  <div id="chat" class="mb-3" style="height:300px; overflow-y:auto;">
    <div class="chat-message bot">Bonjour 👋 Je suis votre assistant médical IA. Quels symptômes ressentez-vous ?</div>
  </div>
  <form id="chatForm" class="d-flex">
    <input type="text" id="userInput" class="form-control me-2" placeholder="Décrivez vos symptômes..." required>
    <button class="btn btn-primary">Envoyer</button>
  </form>
</div>

<script>
  const form = document.getElementById("chatForm");
  const chat = document.getElementById("chat");

  form.addEventListener("submit", async (e) => {
    e.preventDefault();
    const input = document.getElementById("userInput");
    const userText = input.value;

    // Afficher le message utilisateur
    const userMsg = document.createElement("div");
    userMsg.className = "chat-message user";
    userMsg.textContent = userText;
    chat.appendChild(userMsg);

    // Simuler une réponse IA (Ici tu remplacerais par un fetch vers ton backend + API IA)
    const botMsg = document.createElement("div");
    botMsg.className = "chat-message bot";
    botMsg.textContent = "Merci pour cette information : " + userText + " ✅";
    chat.appendChild(botMsg);

    // Auto-scroll
    chat.scrollTop = chat.scrollHeight;
    input.value = "";
  });
</script>

</body>
</html>