import api from './api';

export const notificationService = {
  getAll: (params?: any) => api.get('/admin/notifications', { params }),
  getById: (id: number) => api.get(`/admin/notifications/${id}`),
  create: (data: any) => api.post('/admin/notifications', data),
  delete: (id: number) => api.delete(`/admin/notifications/${id}`),
  markAsRead: (id: number) => api.post(`/admin/notifications/${id}/read`),
  markAllAsRead: () => api.post('/admin/notifications/read-all'),
};
