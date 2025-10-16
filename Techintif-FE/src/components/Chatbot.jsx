// import React, { useEffect } from "react";


// const DialogflowMessenger = () => {
//   useEffect(() => {
//     if (
//       !document.querySelector(
//         'script[src="https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1"]'
//       )
//     ) {
//       const script = document.createElement("script");
//       script.src =
//         "https://www.gstatic.com/dialogflow-console/fast/messenger/bootstrap.js?v=1";
//       script.async = true;
//       document.body.appendChild(script);
//     }

//     // Tambahkan style ke dalam head
//     const style = document.createElement("style");
//     style.innerHTML = `
//       df-messenger {
//         --df-messenger-bot-message: #4A7C2E; /* Warna hijau gelap untuk pesan bot */
//         --df-messenger-user-message: #5F9B4C; /* Warna hijau sedang untuk pesan user */
//         --df-messenger-button-titlebar-color: #3aaf2c; /* Warna hijau terang untuk tombol titlebar */
//         --df-messenger-button-titlebar-text-color: #FFFFFF; /* Warna putih untuk teks title */
//         --df-messenger-chat-background-color: #C9E0B6; /* Warna hijau muda untuk background chat */
//         --df-messenger-font-color: #000000; /* Warna hitam untuk teks */
//         --df-messenger-send-icon: #5F9B4C; /* Warna hijau untuk ikon kirim */
//       }

//       df-messenger[hidden] {
//         display: none; /* Sembunyikan ikon chat default jika perlu */
//       }
//     `;
//     document.head.appendChild(style);

//     return () => {
//       document.head.removeChild(style);
//     };
//   }, []);

//   return (
//     <div>
//       <df-messenger
//         intent="WELCOME"
//         chat-title="Techintif Chatbot"
//         agent-id="897397a5-bd74-446d-badd-314e60b94206"
//         language-code="id"
//       ></df-messenger>
//     </div>
//   );
// };

// export default DialogflowMessenger;
