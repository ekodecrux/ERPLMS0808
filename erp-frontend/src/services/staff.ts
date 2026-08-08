import api from './api';

export const staffService = {
  getAll: (params?: any) => api.get('/admin/staff', { params }),
  getById: (id: number) => api.get(`/admin/staff/${id}`),
  create: (data: any) => api.post('/admin/staff', data),
  update: (id: number, data: any) => api.put(`/admin/staff/${id}`, data),
  delete: (id: number) => api.delete(`/admin/staff/${id}`),

  getAllDepartments: () => api.get('/admin/departments'),
  createDepartment: (data: any) => api.post('/admin/departments', data),

  getAllDesignations: () => api.get('/admin/designations'),
  createDesignation: (data: any) => api.post('/admin/designations', data),

  getPayroll: (staffId: number, params?: any) =>
    api.get(`/admin/payroll/staff/${staffId}`, { params }),
  generatePayroll: (data: any) => api.post('/admin/payroll/generate', data),

  getLeaveRequests: (params?: any) => api.get('/admin/leave-requests', { params }),
  approveLeave: (id: number) => api.post(`/admin/leave-requests/${id}/approve`),
  rejectLeave: (id: number) => api.post(`/admin/leave-requests/${id}/reject`),
};
