import api from './api';

export const settingsService = {
  getSchoolSettings: () => api.get('/admin/school-settings'),
  updateSchoolSettings: (data: any) => api.put('/admin/school-settings', data),

  getSessions: () => api.get('/admin/sessions'),
  createSession: (data: any) => api.post('/admin/sessions', data),
  updateSession: (id: number, data: any) => api.put(`/admin/sessions/${id}`, data),

  getCategories: () => api.get('/admin/categories'),
  createCategory: (data: any) => api.post('/admin/categories', data),

  getRoles: () => api.get('/admin/roles'),
  getPermissions: () => api.get('/admin/roles-permissions'),
  updatePermissions: (data: any) => api.put('/admin/roles-permissions', data),

  getEmailConfig: () => api.get('/admin/email-config'),
  updateEmailConfig: (data: any) => api.put('/admin/email-config', data),

  getSmsConfig: () => api.get('/admin/sms-config'),
  updateSmsConfig: (data: any) => api.put('/admin/sms-config', data),

  getPaymentSettings: () => api.get('/payment/settings'),
  updatePaymentSettings: (data: any) => api.put('/payment/settings', data),

  getGMeetSettings: () => api.get('/admin/gmeet-settings'),
  updateGMeetSettings: (data: any) => api.put('/admin/gmeet-settings', data),

  getZoomSettings: () => api.get('/admin/zoom-settings'),
  updateZoomSettings: (data: any) => api.put('/admin/zoom-settings', data),

  getLanguages: () => api.get('/admin/languages'),
  addLanguage: (data: any) => api.post('/admin/languages', data),
};
