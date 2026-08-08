import React, { useState, useEffect, useRef } from 'react';
import { Send, User, Search, MessageSquare } from 'lucide-react';
import { chatService } from '../../services/chat';
import api from '../../services/api';

const Chat: React.FC = () => {
  const [messages, setMessages] = useState<any[]>([]);
  const [newMessage, setNewMessage] = useState('');
  const [stompClient, setStompClient] = useState<any>(null);
  const [chatUsers, setChatUsers] = useState<any[]>([]);
  const [selectedUser, setSelectedUser] = useState<any>(null);
  const [loading, setLoading] = useState(false);
  const messagesEndRef = useRef<HTMLDivElement>(null);
  
  const currentUser = JSON.parse(localStorage.getItem('user') || '{}');

  const scrollToBottom = () => {
    messagesEndRef.current?.scrollIntoView({ behavior: 'smooth' });
  };

  useEffect(() => {
    scrollToBottom();
  }, [messages]);

  useEffect(() => {
    const token = localStorage.getItem('token');
    if (token) {
      const client = chatService.connect(token);
      setStompClient(client);
      
      const checkConnection = setInterval(() => {
        if (client.connected) {
          chatService.subscribeToChat(client, (msg) => {
            setMessages(prev => [...prev, msg]);
          });
          clearInterval(checkConnection);
        }
      }, 500);
      
      return () => {
        if (client) client.disconnect();
        clearInterval(checkConnection);
      };
    }
  }, []);

  useEffect(() => {
    fetchChatUsers();
    fetchMessages();
  }, []);

  const fetchChatUsers = async () => {
    try {
      const res = await api.get('/admin/chatUser');
      setChatUsers(res.data?.data || []);
    } catch (e) {
      console.error('Error fetching chat users:', e);
    }
  };

  const fetchMessages = async () => {
    setLoading(true);
    try {
      const res = await api.get('/admin/chats');
      setMessages(res.data?.data || []);
    } catch (e) {
      console.error('Error fetching messages:', e);
    }
    setLoading(false);
  };

  const handleSend = () => {
    if (newMessage.trim() && stompClient && stompClient.connected) {
      const messageData = {
        message: newMessage,
        userId: currentUser.id || 1,
        isActive: 'yes',
        createdAt: new Date().toISOString()
      };
      
      chatService.sendMessage(stompClient, messageData);
      setNewMessage('');
    }
  };

  return (
    <div className="flex h-[calc(100vh-120px)] bg-white rounded-lg shadow-sm overflow-hidden border border-gray-200">
      <div className="w-1/3 border-r border-gray-200 flex flex-col">
        <div className="p-4 border-b border-gray-200 bg-gray-50">
          <h2 className="text-lg font-bold text-gray-800">Messages</h2>
          <div className="mt-2 relative">
            <input 
              type="text" 
              placeholder="Search users..." 
              className="w-full pl-9 pr-3 py-2 bg-white border border-gray-300 rounded-md text-sm focus:outline-none focus:ring-1 focus:ring-erp-purple"
            />
            <Search className="absolute left-3 top-2.5 text-gray-400" size={16} />
          </div>
        </div>
        <div className="flex-1 overflow-y-auto">
          {chatUsers.length > 0 ? (
            chatUsers.map((user) => (
              <div 
                key={user.id} 
                onClick={() => setSelectedUser(user)}
                className={`p-4 border-b border-gray-100 cursor-pointer hover:bg-gray-50 transition-colors ${selectedUser?.id === user.id ? 'bg-purple-50' : ''}`}
              >
                <div className="flex items-center gap-3">
                  <div className="w-10 h-10 rounded-full bg-erp-purple/10 flex items-center justify-center text-erp-purple font-bold">
                    {user.name?.charAt(0) || 'U'}
                  </div>
                  <div className="flex-1">
                    <div className="flex justify-between">
                      <h3 className="text-sm font-semibold text-gray-800">{user.name}</h3>
                      <span className="text-[10px] text-gray-400">12:45 PM</span>
                    </div>
                    <p className="text-xs text-gray-500 truncate">{user.description || 'No message'}</p>
                  </div>
                </div>
              </div>
            ))
          ) : (
            <div className="p-8 text-center text-gray-400 text-sm">No users found</div>
          )}
        </div>
      </div>

      <div className="flex-1 flex flex-col bg-gray-50">
        {selectedUser ? (
          <>
            <div className="p-4 bg-white border-b border-gray-200 flex items-center justify-between">
              <div className="flex items-center gap-3">
                <div className="w-10 h-10 rounded-full bg-erp-purple text-white flex items-center justify-center font-bold">
                  {selectedUser.name?.charAt(0)}
                </div>
                <div>
                  <h3 className="text-sm font-bold text-gray-800">{selectedUser.name}</h3>
                  <span className="text-[10px] text-green-500">Online</span>
                </div>
              </div>
            </div>

            <div className="flex-1 overflow-y-auto p-4 space-y-4">
              {messages.map((msg, i) => {
                const isMe = msg.userId === currentUser.id;
                return (
                  <div key={i} className={`flex ${isMe ? 'justify-end' : 'justify-start'}`}>
                    <div className={`max-w-[70%] rounded-lg p-3 ${isMe ? 'bg-erp-purple text-white' : 'bg-white text-gray-800 shadow-sm'}`}>
                      <p className="text-sm">{msg.message || msg.content}</p>
                      <span className={`text-[10px] mt-1 block ${isMe ? 'text-purple-100' : 'text-gray-400'}`}>
                        {msg.createdAt ? new Date(msg.createdAt).toLocaleTimeString() : ''}
                      </span>
                    </div>
                  </div>
                );
              })}
              <div ref={messagesEndRef} />
            </div>

            <div className="p-4 bg-white border-t border-gray-200">
              <div className="flex gap-2">
                <input
                  type="text"
                  value={newMessage}
                  onChange={(e) => setNewMessage(e.target.value)}
                  onKeyPress={(e) => e.key === 'Enter' && handleSend()}
                  placeholder="Type your message here..."
                  className="flex-1 border border-gray-300 rounded-lg px-4 py-2 text-sm focus:outline-none focus:ring-1 focus:ring-erp-purple"
                />
                <button 
                  onClick={handleSend}
                  disabled={!newMessage.trim() || !stompClient?.connected}
                  className="bg-erp-purple text-white px-4 py-2 rounded-lg hover:bg-erp-purple-dark transition-colors disabled:opacity-50"
                >
                  <Send size={18} />
                </button>
              </div>
            </div>
          </>
        ) : (
          <div className="flex-1 flex flex-col items-center justify-center text-gray-400">
            <div className="w-16 h-16 rounded-full bg-gray-100 flex items-center justify-center mb-4">
              <MessageSquare size={32} />
            </div>
            <p>Select a user to start chatting</p>
          </div>
        )}
      </div>
    </div>
  );
};

export default Chat;
