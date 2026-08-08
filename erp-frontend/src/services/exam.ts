import api from './api';

export const examService = {
  getAllExams: (params?: any) => api.get('/exams', { params }),
  getExamById: (id: number) => api.get(`/exams/${id}`),
  createExam: (data: any) => api.post('/exams', data),
  updateExam: (id: number, data: any) => api.put(`/exams/${id}`, data),
  deleteExam: (id: number) => api.delete(`/exams/${id}`),
  getAllExamGroups: () => api.get('/exam-groups'),
  createExamGroup: (data: any) => api.post('/exam-groups', data),
  updateExamGroup: (id: number, data: any) => api.put(`/exam-groups/${id}`, data),
  deleteExamGroup: (id: number) => api.delete(`/exam-groups/${id}`),
  getExamSchedules: (examId: number) => api.get(`/exams/${examId}/schedules`),
  getMarks: (studentId: number, examId: number) => api.get(`/marks/${studentId}/${examId}`),
  saveMarks: (data: any) => api.post('/marks', data),
  updateMarks: (id: number, data: any) => api.put(`/marks/${id}`, data),
};
