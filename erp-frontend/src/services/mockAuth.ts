// Mock auth service for UI demonstration
// This allows the UI to be demonstrated without a running backend

const MOCK_USERS: Record<string, any> = {
  admin: {
    id: 1,
    username: 'admin',
    role: 'Admin',
    schoolId: 1,
    fullName: 'System Administrator',
    email: 'admin@school.com',
  },
  teacher: {
    id: 2,
    username: 'teacher1',
    role: 'Teacher',
    schoolId: 1,
    fullName: 'Rajesh Kumar',
    email: 'teacher@school.com',
    subject: 'Mathematics',
  },
  student: {
    id: 3,
    username: 'student1',
    role: 'Student',
    schoolId: 1,
    fullName: 'Amit Sharma',
    email: 'student@school.com',
    class: '10-A',
    rollNo: '001',
  },
  parent: {
    id: 4,
    username: 'parent1',
    role: 'Parent',
    schoolId: 1,
    fullName: 'Suresh Sharma',
    email: 'parent@school.com',
    studentName: 'Amit Sharma',
    studentClass: '10-A',
  },
};

function generateMockToken(user: any): string {
  // Simple mock JWT-like token
  const header = btoa(JSON.stringify({ alg: 'HS256', typ: 'JWT' }));
  const payload = btoa(JSON.stringify({ sub: user.username, iat: Date.now() / 1000, exp: Date.now() / 1000 + 86400 }));
  const signature = btoa('mock-signature');
  return `${header}.${payload}.${signature}`;
}

export const mockAuthService = {
  login: (credentials: { username: string; password: string }): Promise<any> => {
    return new Promise((resolve, reject) => {
      setTimeout(() => {
        const username = credentials.username.toLowerCase();
        
        if (credentials.password === 'admin123' && MOCK_USERS[username]) {
          const user = MOCK_USERS[username];
          resolve({
            data: {
              success: true,
              message: 'Login successful',
              tokenType: 'Bearer',
              user: user,
              token: generateMockToken(user),
              refreshToken: generateMockToken(user) + '.refresh',
            },
          });
        } else {
          reject({
            response: {
              status: 401,
              data: {
                message: 'Invalid username or password',
              },
            },
          });
        }
      }, 500);
    });
  },

  logout: (): Promise<any> => {
    return Promise.resolve({ data: { success: true } });
  },

  getCurrentUser: (): Promise<any> => {
    return new Promise((resolve) => {
      const storedUser = localStorage.getItem('user');
      if (storedUser) {
        resolve({ data: JSON.parse(storedUser) });
      } else {
        resolve({ data: null });
      }
    });
  },

  // Demo credentials info
  getDemoCredentials: () => ({
    admin: { username: 'admin', password: 'admin123' },
    teacher: { username: 'teacher', password: 'admin123' },
    student: { username: 'student', password: 'admin123' },
    parent: { username: 'parent', password: 'admin123' },
  }),
};
