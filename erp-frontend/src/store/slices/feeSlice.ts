import { createSlice, PayloadAction } from '@reduxjs/toolkit';

interface FeeState {
  feeGroups: any[];
  feeTypes: any[];
  feeMasters: any[];
  studentFees: any[];
  loading: boolean;
}

const initialState: FeeState = {
  feeGroups: [],
  feeTypes: [],
  feeMasters: [],
  studentFees: [],
  loading: false,
};

const feeSlice = createSlice({
  name: 'fees',
  initialState,
  reducers: {
    setFeeGroups: (state, action: PayloadAction<any[]>) => {
      state.feeGroups = action.payload;
    },
    setFeeTypes: (state, action: PayloadAction<any[]>) => {
      state.feeTypes = action.payload;
    },
    setFeeMasters: (state, action: PayloadAction<any[]>) => {
      state.feeMasters = action.payload;
    },
    setStudentFees: (state, action: PayloadAction<any[]>) => {
      state.studentFees = action.payload;
    },
    setLoading: (state, action: PayloadAction<boolean>) => {
      state.loading = action.payload;
    },
  },
});

export const { setFeeGroups, setFeeTypes, setFeeMasters, setStudentFees, setLoading } = feeSlice.actions;
export default feeSlice.reducer;
