import api from './api';

export const transportService = {
  getAllVehicles: (params?: any) => api.get('/vehicles', { params }),
  createVehicle: (data: any) => api.post('/vehicles', data),
  updateVehicle: (id: number, data: any) => api.put(`/vehicles/${id}`, data),
  deleteVehicle: (id: number) => api.delete(`/vehicles/${id}`),
  getAllRoutes: (params?: any) => api.get('/routes', { params }),
  createRoute: (data: any) => api.post('/routes', data),
  updateRoute: (id: number, data: any) => api.put(`/routes/${id}`, data),
  deleteRoute: (id: number) => api.delete(`/routes/${id}`),
  assignStudent: (studentId: number, routeId: number) => api.post('/routes/assign', { studentId, routeId }),
};
