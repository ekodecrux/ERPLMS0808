import api from './api';
import SockJS from 'sockjs-client';
import { Stomp } from '@stomp/stompjs';

export const chatService = {
  connect: (token: string) => {
    const ws = new SockJS('/ws');
    const stompClient = Stomp.over(ws);
    stompClient.connect({ Authorization: `Bearer ${token}` }, () => {
      console.log('WebSocket connected');
    });
    return stompClient;
  },

  sendMessage: (stompClient: any, message: any) => {
    stompClient.send('/app/chat/send', {}, JSON.stringify(message));
  },

  subscribeToChat: (stompClient: any, callback: (msg: any) => void) => {
    stompClient.subscribe('/topic/chat', (msg: any) => {
      callback(JSON.parse(msg.body));
    });
  },

  subscribeToNotifications: (stompClient: any, callback: (msg: any) => void) => {
    stompClient.subscribe('/topic/notifications', (msg: any) => {
      callback(JSON.parse(msg.body));
    });
  },
};
