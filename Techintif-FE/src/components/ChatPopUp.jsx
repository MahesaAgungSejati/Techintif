import React, { useState, useEffect } from "react";
import "./ChatPopUp.css";
import { MessageCircle, X } from "lucide-react";

const ChatPopUp = () => {
  const phoneNumber = "6285604236501"; // Ganti dengan nomor WhatsApp
  const whatsappURL = `https://wa.me/${phoneNumber}`;

  const [isOpen, setIsOpen] = useState(true); // Pastikan default true
  const [showText, setShowText] = useState(true); // State untuk teks "Yuk hubungi kami!"

  useEffect(() => {
    // Setelah 5 detik, teks "Yuk hubungi kami!" akan hilang
    const timer = setTimeout(() => {
      setShowText(true);
    }, );

    return () => clearTimeout(timer);
  }, []);

  return (
    <div className="chat-popup-container">
      {isOpen && (
        <div className="chat-message">
          {showText && <span className="chat-text">Klik icon dan hubungi kami!</span>}
          <button className="close-btn" onClick={() => setIsOpen(false)}>
            <X size={18} />
          </button>
        </div>
      )}
      <a href={whatsappURL} target="_blank" rel="noopener noreferrer" className="chat-popup">
        <MessageCircle size={28} />
      </a>
    </div>
  );
};

export default ChatPopUp;
