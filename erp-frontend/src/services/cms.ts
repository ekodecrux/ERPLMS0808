import api from './api';

export const cmsService = {
  getAllPages: () => api.get('/admin/cms-pages'),
  createPage: (data: any) => api.post('/admin/cms-pages', data),
  updatePage: (id: number, data: any) => api.put(`/admin/cms-pages/${id}`, data),
  deletePage: (id: number) => api.delete(`/admin/cms-pages/${id}`),

  getAllMenus: () => api.get('/admin/cms-menus'),
  createMenu: (data: any) => api.post('/admin/cms-menus', data),
  updateMenu: (id: number, data: any) => api.put(`/admin/cms-menus/${id}`, data),

  getAllPrograms: () => api.get('/admin/cms-programs'),
  createProgram: (data: any) => api.post('/admin/cms-programs', data),
  updateProgram: (id: number, data: any) => api.put(`/admin/cms-programs/${id}`, data),

  getSettings: () => api.get('/admin/front-cms-settings'),
  updateSettings: (data: any) => api.put('/admin/front-cms-settings', data),
};
