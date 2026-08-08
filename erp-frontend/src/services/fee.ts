import api from './api';

export const feeService = {
  getAllFeeGroups: (params?: any) => api.get('/fee-groups', { params }),
  createFeeGroup: (data: any) => api.post('/fee-groups', data),
  updateFeeGroup: (id: number, data: any) => api.put(`/fee-groups/${id}`, data),
  deleteFeeGroup: (id: number) => api.delete(`/fee-groups/${id}`),
  getAllFeeMasters: (params?: any) => api.get('/fee-masters', { params }),
  createFeeMaster: (data: any) => api.post('/fee-masters', data),
  depositFee: (data: any) => api.post('/fee-deposits', data),
  getStudentFees: (studentId: number) => api.get(`/fees/student/${studentId}`),
  getFeeCollectionReport: (params?: any) => api.get('/fees/collection-report', { params }),
  getFeeDueReport: (params?: any) => api.get('/fees/due-report', { params }),
  payOnline: (data: any) => api.post('/fees/online-payment', data),
};
