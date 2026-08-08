import api from './api';

export const uploadService = {
  uploadImage: (file: File) => {
    const formData = new FormData();
    formData.append('file', file);
    return api.post('/upload/image', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
  },

  uploadDocument: (file: File) => {
    const formData = new FormData();
    formData.append('file', file);
    return api.post('/upload/document', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
  },

  uploadBulk: (files: File[]) => {
    const formData = new FormData();
    files.forEach((file) => formData.append('files', file));
    return api.post('/upload/bulk', formData, {
      headers: { 'Content-Type': 'multipart/form-data' },
    });
  },

  download: (filename: string) =>
    api.get(`/upload/download/${filename}`, { responseType: 'blob' }),

  delete: (filename: string) =>
    api.delete(`/upload/${filename}`),
};
