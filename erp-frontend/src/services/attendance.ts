import api from './api';

export const attendanceService = {
  getAttendance: (classId: number, sectionId: number, date: string) => 
    api.get('/attendance', { params: { classId, sectionId, date } }),
  markAttendance: (data: any) => api.post('/attendance', data),
  getAttendanceReport: (studentId: number, month?: number, year?: number) => 
    api.get(`/attendance/student/${studentId}`, { params: { month, year } }),
  getStaffAttendance: (staffId: number, month?: number, year?: number) => 
    api.get(`/attendance/staff/${staffId}`, { params: { month, year } }),
  markStaffAttendance: (data: any) => api.post('/attendance/staff', data),
};
