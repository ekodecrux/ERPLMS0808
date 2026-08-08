import api from './api';
import SockJS from 'sockjs-client';
import { Stomp } from '@stomp/stompjs';

export const chatService = {
  getUsers: async () => {
    let schoolId = '1';
    const userStr = localStorage.getItem('user');
    if (userStr) {
      try {
        const user = JSON.parse(userStr);
        schoolId = user.schoolId?.toString() || '1';
      } catch (e) {
        console.error('Error parsing user from localStorage', e);
      }
    }
    const response = await api.get('/chatUser/list', {
      headers: {
        'X-Tenant-ID': schoolId
      }
    });
    return response.data;
  },
  getMessages: async () => {
    let schoolId = '1';
    const userStr = localStorage.getItem('user');
    if (userStr) {
      try {
        const user = JSON.parse(userStr);
        schoolId = user.schoolId?.toString() || '1';
      } catch (e) {
        console.error('Error parsing user from localStorage', e);
      }
    }
    const response = await api.get('/chat/list', {
      headers: {
        'X-Tenant-ID': schoolId
      }
    });
    return response.data;
  },
  connect: (token: string) => {
    const ws = new SockJS('/ws');
    const stompClient = Stomp.over(ws);
    
    let schoolId = '1';
    const userStr = localStorage.getItem('user');
    if (userStr) {
      try {
        const user = JSON.parse(userStr);
        schoolId = user.schoolId?.toString() || '1';
      } catch (e) {
        console.error('Error parsing user from localStorage', e);
      }
    }
    
    stompClient.connect({ 
      Authorization: `Bearer ${token}`,
      'X-Tenant-ID': schoolId
    }, () => {
      console.log('WebSocket connected');
    });
    return stompClient;
  },
  sendMessage: (stompClient: any, message: any) => {
    let schoolId = '1';
    const userStr = localStorage.getItem('user');
    if (userStr) {
      try {
        const user = JSON.parse(userStr);
        schoolId = user.schoolId?.toString() || '1';
      } catch (e) {
        console.error('Error parsing user from localStorage', e);
      }
    }

    stompClient.send('/app/chat/send', {
      'X-Tenant-ID': schoolId
    }, JSON.stringify(message));
  },
  subscribeToChat: (stompClient: any, callback: (msg: any) => void) => {
    stompClient.subscribe('/topic/chat', (msg: any) => {
      const response = JSON.parse(msg.body);
      // Handle ApiResponse wrapper
      if (response.success && response.data) {
        callback(response.data);
      } else {
        callback(response);
      }
    });
  },
  subscribeToNotifications: (stompClient: any, callback: (msg: any) => void) => {
    stompClient.subscribe('/topic/notifications', (msg: any) => {
      const response = JSON.parse(msg.body);
      if (response.success && response.data) {
        callback(response.data);
      } else {
        callback(response);
      }
    });
  },
};
