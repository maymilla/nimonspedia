import { useState, useEffect, useRef } from 'react';
import '../App.css';

export default function Chat() {
  const [inputMessage, setInputMessage] = useState('');
  const [messages, setMessages] = useState([
    { id: 1, text: 'Halo kak👋', type: 'left' },
    { id: 2, text: 'Ada barang diskon ga?', type: 'right' }
  ]);
  const [error, setError] = useState('');
  const [isLoading, setIsLoading] = useState(false);
  const messagesEndRef = useRef(null);
  const MAX_MESSAGE_LENGTH = 500;

  const scrollToBottom = () => {
    try {
      messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
    } catch (err) {
      console.error('Error scrolling to bottom:', err);
    }
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  const sendMessage = () => {
    try {
      setError('');

      const msg = inputMessage.trim();
      
      if (!msg) {
        setError('Pesan tidak boleh kosong');
        return;
      }

      setIsLoading(true);

      const newMessage = {
        id: Date.now(), 
        text: msg,
        type: 'right'
      };

      setMessages(prevMessages => [...prevMessages, newMessage]);
      setInputMessage('');
      
      setTimeout(() => {
        setIsLoading(false);
      }, 300);

    } catch (err) {
      console.error('Error sending message:', err);
      setError('Gagal mengirim pesan. Silakan coba lagi.');
      setIsLoading(false);
    }
  };

  const handleKeyPress = (e) => {
    if (e.key === 'Enter' && !isLoading) {
      sendMessage();
    }
  };

  const handleInputChange = (e) => {
    const value = e.target.value;
    setInputMessage(value);

    if (value.length > MAX_MESSAGE_LENGTH) {
      return;
    }
    
    if (error) {
      setError('');
    }

    if (value.length > MAX_MESSAGE_LENGTH - 50) {
      setError(`${MAX_MESSAGE_LENGTH - value.length} karakter tersisa`);
    }
  };

  return (
    <div className="chat-container">
      {/* Sidebar */}
      <div className="chat-list">
        <div className="chat-header">Chat</div>

        <div className="room">
          <div>
            <div className="room-name">Nimon Shop</div>
            <div className="room-preview">Halo, ada yang bisa dibantu?</div>
          </div>
          <div className="timestamp">2m</div>
        </div>

        <div className="room">
          <div>
            <div className="room-name">Banana Store</div>
            <div className="room-preview">Sip bro!</div>
          </div>
          <div className="timestamp">10m</div>
        </div>
      </div>

      {/* Chat Room */}
      <div className="chat-room">
        <div className="chat-title">Nimon Shop</div>

        <div className="messages">
          {messages.map((message) => (
            <div key={message.id} className={`message ${message.type}`}>
              {message.text}
            </div>
          ))}
          <div ref={messagesEndRef} />
        </div>

        <div className="input-area">
          {error && <div className="error-message">{error}</div>}
          <div className='input-and-button'>
            <input
              type="text"
              value={inputMessage}
              onChange={handleInputChange}
              onKeyPress={handleKeyPress}
              placeholder="Tulis pesan..."
              maxLength={MAX_MESSAGE_LENGTH}
            />
            <button onClick={sendMessage}>Kirim</button>
          </div>
        </div>
      </div>
    </div>
  );
}
