using System.Windows;
using System.Windows.Controls;
using Microsoft.Data.SqlClient;
using StudentRegistration.Models;
using StudentRegistration.Repositories;

namespace StudentRegistration;

public partial class MainWindow : Window
{
    private readonly StudentRepository _studentRepository;
    private int? _selectedStudentId;
    private bool _isInitializing = true;

    public MainWindow()
    {
        InitializeComponent();
        _studentRepository = new StudentRepository();
        LoadPrograms();
        LoadStudents();
        _isInitializing = false;
    }

    public void LoadPrograms()
    {
        try
        {
            var programs = _studentRepository.GetPrograms();
            ProgramComboBox.ItemsSource = programs;
            if (programs.Count > 0 && ProgramComboBox.SelectedIndex < 0)
            {
                ProgramComboBox.SelectedIndex = 0;
            }

            var filterList = new List<Program>
            {
                new Program { ProgramId = 0, ProgramCode = "ALL", ProgramName = "Semua Program Studi" }
            };
            filterList.AddRange(programs);

            var previousFilter = FilterProgramComboBox.SelectedValue;
            FilterProgramComboBox.ItemsSource = filterList;
            FilterProgramComboBox.SelectedValue = previousFilter ?? 0;

            ProgramSummaryText.Text = "Sebaran: " + string.Join(" | ",
                programs.Select(p => $"{p.ProgramCode}: {p.StudentCount}"));
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    public void LoadStudents(int? programIdFilter = null)
    {
        try
        {
            int? activeFilter = programIdFilter;
            if (!activeFilter.HasValue && FilterProgramComboBox.SelectedValue is int selectedVal && selectedVal > 0)
            {
                activeFilter = selectedVal;
            }

            var students = _studentRepository.GetAll(activeFilter);
            StudentDataGrid.ItemsSource = students;

            int totalCount = _studentRepository.GetTotalCount();
            TotalCountText.Text = totalCount.ToString();
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    public void SelectFilterProgram(int programId)
    {
        FilterProgramComboBox.SelectedValue = programId;
    }

    private void RefreshButton_Click(object sender, RoutedEventArgs e)
    {
        LoadPrograms();
        LoadStudents();
    }

    private void FilterProgramComboBox_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (_isInitializing) return;
        LoadStudents();
    }

    private void StudentDataGrid_SelectionChanged(object sender, SelectionChangedEventArgs e)
    {
        if (StudentDataGrid.SelectedItem is Student student)
        {
            _selectedStudentId = student.StudentId;
            NimTextBox.Text = student.NIM;
            NameTextBox.Text = student.Name;
            ProgramComboBox.SelectedValue = student.ProgramId;
            BirthDatePicker.SelectedDate = student.BirthDate;
            PhoneTextBox.Text = student.PhoneNumber;
            AddressTextBox.Text = student.Address;
        }
    }

    private void AddButton_Click(object sender, RoutedEventArgs e)
    {
        if (!ValidateForm(out var student)) return;

        try
        {
            _studentRepository.Insert(student);
            ResetForm();
            LoadPrograms();
            LoadStudents();
            MessageBox.Show("Mahasiswa berhasil didaftarkan!", "Sukses", MessageBoxButton.OK, MessageBoxImage.Information);
        }
        catch (SqlException ex) when (ex.Number == 2627 || ex.Number == 2601)
        {
            MessageBox.Show($"NIM '{student.NIM}' sudah terdaftar (UNIQUE constraint)!", "Duplikat NIM", MessageBoxButton.OK, MessageBoxImage.Warning);
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    private void UpdateButton_Click(object sender, RoutedEventArgs e)
    {
        if (!_selectedStudentId.HasValue)
        {
            MessageBox.Show("Pilih data mahasiswa di tabel terlebih dahulu.", "Peringatan", MessageBoxButton.OK, MessageBoxImage.Warning);
            return;
        }

        if (!ValidateForm(out var student)) return;
        student.StudentId = _selectedStudentId.Value;

        try
        {
            _studentRepository.Update(student);
            ResetForm();
            LoadPrograms();
            LoadStudents();
            MessageBox.Show("Data mahasiswa berhasil diperbarui!", "Sukses", MessageBoxButton.OK, MessageBoxImage.Information);
        }
        catch (SqlException ex) when (ex.Number == 2627 || ex.Number == 2601)
        {
            MessageBox.Show($"NIM '{student.NIM}' sudah digunakan mahasiswa lain!", "Duplikat NIM", MessageBoxButton.OK, MessageBoxImage.Warning);
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    private void DeleteButton_Click(object sender, RoutedEventArgs e)
    {
        if (!_selectedStudentId.HasValue)
        {
            MessageBox.Show("Pilih data mahasiswa yang akan dihapus.", "Peringatan", MessageBoxButton.OK, MessageBoxImage.Warning);
            return;
        }

        var confirm = MessageBox.Show($"Yakin ingin menghapus data '{NameTextBox.Text}'?", "Konfirmasi Hapus",
            MessageBoxButton.YesNo, MessageBoxImage.Question);

        if (confirm != MessageBoxResult.Yes) return;

        try
        {
            _studentRepository.Delete(_selectedStudentId.Value);
            ResetForm();
            LoadPrograms();
            LoadStudents();
            MessageBox.Show("Data mahasiswa berhasil dihapus.", "Sukses", MessageBoxButton.OK, MessageBoxImage.Information);
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error", MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    private void ResetButton_Click(object sender, RoutedEventArgs e)
    {
        ResetForm();
    }

    private void ResetForm()
    {
        _selectedStudentId = null;
        NimTextBox.Text = string.Empty;
        NameTextBox.Text = string.Empty;
        if (ProgramComboBox.Items.Count > 0) ProgramComboBox.SelectedIndex = 0;
        BirthDatePicker.SelectedDate = null;
        PhoneTextBox.Text = string.Empty;
        AddressTextBox.Text = string.Empty;
        StudentDataGrid.SelectedItem = null;
    }

    private bool ValidateForm(out Student student)
    {
        student = new Student();
        if (string.IsNullOrWhiteSpace(NimTextBox.Text) ||
            string.IsNullOrWhiteSpace(NameTextBox.Text) ||
            ProgramComboBox.SelectedValue is not int programId)
        {
            MessageBox.Show("NIM, Nama Lengkap, dan Program Studi wajib diisi!", "Validasi", MessageBoxButton.OK, MessageBoxImage.Warning);
            return false;
        }

        student.NIM = NimTextBox.Text.Trim();
        student.Name = NameTextBox.Text.Trim();
        student.ProgramId = programId;
        student.BirthDate = BirthDatePicker.SelectedDate;
        student.PhoneNumber = PhoneTextBox.Text.Trim();
        student.Address = AddressTextBox.Text.Trim();
        return true;
    }
}
