import api from './api';

export const admissionService = {
  submitApplication: (data: any) => api.post('/students/online-admission', data),
  getAllApplications: (params?: any) => api.get('/admin/students/online-applications', { params }),
  getApplicationById: (id: number) => api.get(`/admin/students/online-applications/${id}`),
  approveApplication: (id: number) => api.post(`/admin/students/online-applications/${id}/approve`),
  rejectApplication: (id: number) => api.post(`/admin/students/online-applications/${id}/reject`),

  // Payment gateways
  createStripePayment: (data: any) => api.post('/payment/stripe/create-intent', data),
  createRazorpayOrder: (data: any) => api.post('/payment/razorpay/create-order', data),
  createPaytmPayment: (data: any) => api.post('/payment/paytm/create-checksum', data),
};
