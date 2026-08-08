import api from './api';

export const studentService = {
  getAll: (params?: any) =>
    api.get('/admin/students', { params }),

  getById: (id: number) =>
    api.get(`/admin/students/${id}`),

  create: (data: any) =>
    api.post('/admin/students', data),

  update: (id: number, data: any) =>
    api.put(`/admin/students/${id}`, data),

  delete: (id: number) =>
    api.delete(`/admin/students/${id}`),

  getByClassSection: (classId: number, sectionId: number) =>
    api.get(`/admin/students/class/${classId}/section/${sectionId}`),

  getBirthdays: (date: string) =>
    api.get('/admin/students/birthdays', { params: { date } }),

  getAttendance: (studentId: number, params?: any) =>
    api.get(`/admin/students/${studentId}/attendance`, { params }),

  getFees: (studentId: number) =>
    api.get(`/admin/students/${studentId}/fees`),

  getMarkSheet: (studentId: number, examGroupId: number) =>
    api.get(`/admin/students/${studentId}/marksheet/${examGroupId}`),
};
