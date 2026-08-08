import api from './api';

export const hostelService = {
  getAllHostels: (params?: any) => api.get('/hostels', { params }),
  createHostel: (data: any) => api.post('/hostels', data),
  updateHostel: (id: number, data: any) => api.put(`/hostels/${id}`, data),
  deleteHostel: (id: number) => api.delete(`/hostels/${id}`),
  getAllRooms: (params?: any) => api.get('/hostel-rooms', { params }),
  createRoom: (data: any) => api.post('/hostel-rooms', data),
  assignStudent: (data: any) => api.post('/hostel-rooms/assign', data),
  unassignStudent: (id: number) => api.delete(`/hostel-rooms/assign/${id}`),
};
