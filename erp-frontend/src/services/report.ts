import api from './api';

export const reportService = {
  exportReport: (data: any) => api.post('/reports/export', data, { responseType: 'blob' }),
  getAttendanceReport: (params?: any) => api.get('/reports/attendance', { params }),
  getFeeReport: (params?: any) => api.get('/reports/fees', { params }),
  getMarksheet: (studentId: number, examId?: number) => api.get(`/reports/marksheet/${studentId}`, { params: { examId } }),
  getAcademicReport: (params?: any) => api.get('/reports/academic', { params }),
  getStaffReport: (params?: any) => api.get('/reports/staff', { params }),
  getBalanceSheet: (params?: any) => api.get('/reports/balance-sheet', { params }),
  getIncomeReport: (params?: any) => api.get('/reports/income', { params }),
  getExpenseReport: (params?: any) => api.get('/reports/expense', { params }),
  getPayrollReport: (params?: any) => api.get('/reports/payroll', { params }),
};
