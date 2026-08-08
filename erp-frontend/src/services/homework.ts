import api from './api';

export const homeworkService = {
  getAll: (params?: any) => api.get('/homework', { params }),
  getById: (id: number) => api.get(`/homework/${id}`),
  create: (data: any) => api.post('/homework', data),
  update: (id: number, data: any) => api.put(`/homework/${id}`, data),
  delete: (id: number) => api.delete(`/homework/${id}`),
  getByClass: (classId: number, sectionId: number) => api.get('/homework', { params: { classId, sectionId } }),
};
