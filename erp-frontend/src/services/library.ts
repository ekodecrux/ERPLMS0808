import api from './api';

export const libraryService = {
  getAllBooks: (params?: any) => api.get('/books', { params }),
  createBook: (data: any) => api.post('/books', data),
  updateBook: (id: number, data: any) => api.put(`/books/${id}`, data),
  deleteBook: (id: number) => api.delete(`/books/${id}`),
  issueBook: (data: any) => api.post('/books/issue', data),
  returnBook: (id: number) => api.post(`/books/${id}/return`),
  getIssuedBooks: (params?: any) => api.get('/books/issued', { params }),
};
