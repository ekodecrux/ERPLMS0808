import { createSlice, PayloadAction } from '@reduxjs/toolkit';

interface Student {
  id: number;
  admissionNo: string;
  rollNo: string;
  firstname: string;
  middlename: string;
  lastname: string;
  classId: number;
  sectionId: number;
  [key: string]: any;
}

interface StudentState {
  students: Student[];
  currentStudent: Student | null;
  totalCount: number;
  loading: boolean;
  filters: {
    classId?: number;
    sectionId?: number;
    search?: string;
    gender?: string;
  };
}

const initialState: StudentState = {
  students: [],
  currentStudent: null,
  totalCount: 0,
  loading: false,
  filters: {},
};

const studentSlice = createSlice({
  name: 'students',
  initialState,
  reducers: {
    setStudents: (state, action: PayloadAction<Student[]>) => {
      state.students = action.payload;
    },
    setCurrentStudent: (state, action: PayloadAction<Student | null>) => {
      state.currentStudent = action.payload;
    },
    setTotalCount: (state, action: PayloadAction<number>) => {
      state.totalCount = action.payload;
    },
    setLoading: (state, action: PayloadAction<boolean>) => {
      state.loading = action.payload;
    },
    setFilters: (state, action: PayloadAction<Partial<StudentState['filters']>>) => {
      state.filters = { ...state.filters, ...action.payload };
    },
    clearFilters: (state) => {
      state.filters = {};
    },
  },
});

export const { setStudents, setCurrentStudent, setTotalCount, setLoading, setFilters, clearFilters } = studentSlice.actions;
export default studentSlice.reducer;
