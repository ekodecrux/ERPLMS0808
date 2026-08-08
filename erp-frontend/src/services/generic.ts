import api from './api';

// Generic service factory for CRUD operations
const createCRUDService = (endpoint: string) => ({
  getAll: (params?: any) => api.get(endpoint, { params }),
  getById: (id: number) => api.get(`${endpoint}/${id}`),
  create: (data: any) => api.post(endpoint, data),
  update: (id: number, data: any) => api.put(`${endpoint}/${id}`, data),
  delete: (id: number) => api.delete(`${endpoint}/${id}`),
});

export const classService = createCRUDService('/classes');
export const sectionService = createCRUDService('/sections');
export const subjectService = createCRUDService('/subjects');
export const routineService = createCRUDService('/routines');
export const syllabusService = createCRUDService('/syllabus');
export const downloadService = createCRUDService('/downloads');
export const noticeService = createCRUDService('/notices');
export const eventService = createCRUDService('/events');
export const complaintService = createCRUDService('/complaints');
export const visitorService = createCRUDService('/visitors');
export const leaveService = createCRUDService('/leave-requests');
export const certificateService = createCRUDService('/certificates');
export const incomeService = createCRUDService('/incomes');
export const expenseService = createCRUDService('/expenses');
export const payrollService = createCRUDService('/payroll');
export const departmentService = createCRUDService('/departments');
export const designationService = createCRUDService('/designations');
export const leaveTypeService = createCRUDService('/leave-types');
export const sessionService = createCRUDService('/sessions');
export const languageService = createCRUDService('/languages');
export const frontPageService = createCRUDService('/front-pages');
export const galleryService = createCRUDService('/gallery');
export const contactService = createCRUDService('/contact-us');
export const emailConfigService = createCRUDService('/email-config');
export const smsConfigService = createCRUDService('/sms-config');
