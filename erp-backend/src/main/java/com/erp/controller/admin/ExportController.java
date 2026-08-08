package com.erp.controller.admin;

import com.erp.entity.Expense;
import com.erp.entity.Income;
import com.erp.repository.ExpenseRepository;
import com.erp.repository.IncomeRepository;
import jakarta.servlet.http.HttpServletResponse;
import lombok.RequiredArgsConstructor;
import org.apache.poi.ss.usermodel.*;
import org.apache.poi.xssf.usermodel.XSSFWorkbook;
import org.springframework.web.bind.annotation.*;

import java.io.IOException;
import java.util.List;

@RestController
@RequestMapping("/api/v1/export")
@RequiredArgsConstructor
public class ExportController {

    private final ExpenseRepository expenseRepository;
    private final IncomeRepository incomeRepository;

    @GetMapping("/expenses/excel")
    public void exportExpensesExcel(HttpServletResponse response) throws IOException {
        List<Expense> expenses = expenseRepository.findAll();
        
        Workbook workbook = new XSSFWorkbook();
        Sheet sheet = workbook.createSheet("Expenses");
        
        Row header = sheet.createRow(0);
        header.createCell(0).setCellValue("ID");
        header.createCell(1).setCellValue("Description");
        header.createCell(2).setCellValue("Category");
        header.createCell(3).setCellValue("Date");
        header.createCell(4).setCellValue("Amount");
        
        int rowIdx = 1;
        for (Expense expense : expenses) {
            Row row = sheet.createRow(rowIdx++);
            row.createCell(0).setCellValue(expense.getId());
            row.createCell(1).setCellValue(expense.getDescription());
            row.createCell(2).setCellValue(expense.getCategory());
            row.createCell(3).setCellValue(expense.getExpenseDate().toString());
            row.createCell(4).setCellValue(expense.getAmount().doubleValue());
        }
        
        response.setContentType("application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        response.setHeader("Content-Disposition", "attachment; filename=expenses.xlsx");
        workbook.write(response.getOutputStream());
        workbook.close();
    }

    @GetMapping("/income/excel")
    public void exportIncomeExcel(HttpServletResponse response) throws IOException {
        List<Income> incomes = incomeRepository.findAll();
        
        Workbook workbook = new XSSFWorkbook();
        Sheet sheet = workbook.createSheet("Income");
        
        Row header = sheet.createRow(0);
        header.createCell(0).setCellValue("ID");
        header.createCell(1).setCellValue("Description");
        header.createCell(2).setCellValue("Source");
        header.createCell(3).setCellValue("Date");
        header.createCell(4).setCellValue("Amount");
        
        int rowIdx = 1;
        for (Income income : incomes) {
            Row row = sheet.createRow(rowIdx++);
            row.createCell(0).setCellValue(income.getId());
            row.createCell(1).setCellValue(income.getDescription());
            row.createCell(2).setCellValue(income.getSource());
            row.createCell(3).setCellValue(income.getIncomeDate().toString());
            row.createCell(4).setCellValue(income.getAmount().doubleValue());
        }
        
        response.setContentType("application/vnd.openxmlformats-officedocument.spreadsheetml.sheet");
        response.setHeader("Content-Disposition", "attachment; filename=income.xlsx");
        workbook.write(response.getOutputStream());
        workbook.close();
    }
}
