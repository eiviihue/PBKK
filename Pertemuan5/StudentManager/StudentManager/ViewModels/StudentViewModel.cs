using StudentManager.Data;
using StudentManager.Models;
using System;
using System.Collections.Generic;
using System.Collections.ObjectModel;
using System.ComponentModel;
using System.Runtime.CompilerServices;
using System.Text;
using System.Windows;
using System.Windows.Input;

namespace StudentManager.ViewModels
{
    public class StudentViewModel : INotifyPropertyChanged
    {
        private readonly StudentRepository _repository = new StudentRepository();

        // ─── Observable Collection ────────────────────────────────────────────
        private ObservableCollection<Student> _students = new();
        public ObservableCollection<Student> Students
        {
            get => _students;
            set { _students = value; OnPropertyChanged(); }
        }

        // ─── Selected Student ─────────────────────────────────────────────────
        private Student? _selectedStudent;
        public Student? SelectedStudent
        {
            get => _selectedStudent;
            set
            {
                _selectedStudent = value;
                OnPropertyChanged();
                if (value != null)
                {
                    InputNIM     = value.NIM;
                    InputNama    = value.Nama;
                    InputJurusan = value.Jurusan;
                    InputGender  = value.Gender;
                    InputEmail   = value.Email;
                }
            }
        }

        // ─── Form Input Properties ────────────────────────────────────────────
        private string _inputNIM = "";
        public string InputNIM
        {
            get => _inputNIM;
            set { _inputNIM = value; OnPropertyChanged(); }
        }

        private string _inputNama = "";
        public string InputNama
        {
            get => _inputNama;
            set { _inputNama = value; OnPropertyChanged(); }
        }

        private string _inputJurusan = "";
        public string InputJurusan
        {
            get => _inputJurusan;
            set { _inputJurusan = value; OnPropertyChanged(); }
        }

        private string _inputGender = "";
        public string InputGender
        {
            get => _inputGender;
            set { _inputGender = value; OnPropertyChanged(); }
        }

        private string _inputEmail = "";
        public string InputEmail
        {
            get => _inputEmail;
            set { _inputEmail = value; OnPropertyChanged(); }
        }

        private string _searchKeyword = "";
        public string SearchKeyword
        {
            get => _searchKeyword;
            set { _searchKeyword = value; OnPropertyChanged(); }
        }

        // ─── Commands ─────────────────────────────────────────────────────────
        public ICommand LoadCommand   { get; }
        public ICommand AddCommand    { get; }
        public ICommand UpdateCommand { get; }
        public ICommand DeleteCommand { get; }
        public ICommand SearchCommand { get; }
        public ICommand ClearCommand  { get; }

        // ─── Constructor ──────────────────────────────────────────────────────
        public StudentViewModel()
        {
            LoadCommand   = new RelayCommand(LoadStudents);
            AddCommand    = new RelayCommand(AddStudent);
            UpdateCommand = new RelayCommand(UpdateStudent);
            DeleteCommand = new RelayCommand(DeleteStudent);
            SearchCommand = new RelayCommand(SearchStudents);
            ClearCommand  = new RelayCommand(ClearForm);

            LoadStudents();
        }

        // ─── Command Handlers ─────────────────────────────────────────────────
        private void LoadStudents()
        {
            try
            {
                var list = _repository.GetAll();
                Students = new ObservableCollection<Student>(list);
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Gagal memuat data: {ex.Message}", "Error",
                    MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private void AddStudent()
        {
            if (!ValidateInput()) return;
            try
            {
                var student = new Student
                {
                    NIM     = InputNIM,
                    Nama    = InputNama,
                    Jurusan = InputJurusan,
                    Gender  = InputGender,
                    Email   = InputEmail
                };
                _repository.Insert(student);
                LoadStudents();
                ClearForm();
                MessageBox.Show("Data mahasiswa berhasil ditambahkan!", "Sukses",
                    MessageBoxButton.OK, MessageBoxImage.Information);
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Gagal menambah data: {ex.Message}", "Error",
                    MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private void UpdateStudent()
        {
            if (SelectedStudent == null)
            {
                MessageBox.Show("Pilih mahasiswa yang ingin diupdate!", "Peringatan",
                    MessageBoxButton.OK, MessageBoxImage.Warning);
                return;
            }
            if (!ValidateInput()) return;
            try
            {
                var student = new Student
                {
                    Id      = SelectedStudent.Id,
                    NIM     = InputNIM,
                    Nama    = InputNama,
                    Jurusan = InputJurusan,
                    Gender  = InputGender,
                    Email   = InputEmail
                };
                _repository.Update(student);
                LoadStudents();
                ClearForm();
                MessageBox.Show("Data mahasiswa berhasil diupdate!", "Sukses",
                    MessageBoxButton.OK, MessageBoxImage.Information);
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Gagal mengupdate data: {ex.Message}", "Error",
                    MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private void DeleteStudent()
        {
            if (SelectedStudent == null)
            {
                MessageBox.Show("Pilih mahasiswa yang ingin dihapus!", "Peringatan",
                    MessageBoxButton.OK, MessageBoxImage.Warning);
                return;
            }
            var result = MessageBox.Show(
                $"Yakin ingin menghapus mahasiswa {SelectedStudent.Nama}?",
                "Konfirmasi Hapus",
                MessageBoxButton.YesNo,
                MessageBoxImage.Question);

            if (result == MessageBoxResult.Yes)
            {
                try
                {
                    _repository.Delete(SelectedStudent.Id);
                    LoadStudents();
                    ClearForm();
                    MessageBox.Show("Data mahasiswa berhasil dihapus!", "Sukses",
                        MessageBoxButton.OK, MessageBoxImage.Information);
                }
                catch (Exception ex)
                {
                    MessageBox.Show($"Gagal menghapus data: {ex.Message}", "Error",
                        MessageBoxButton.OK, MessageBoxImage.Error);
                }
            }
        }

        private void SearchStudents()
        {
            try
            {
                if (string.IsNullOrWhiteSpace(SearchKeyword))
                {
                    LoadStudents();
                    return;
                }
                var list = _repository.Search(SearchKeyword);
                Students = new ObservableCollection<Student>(list);
            }
            catch (Exception ex)
            {
                MessageBox.Show($"Gagal mencari data: {ex.Message}", "Error",
                    MessageBoxButton.OK, MessageBoxImage.Error);
            }
        }

        private void ClearForm()
        {
            InputNIM     = "";
            InputNama    = "";
            InputJurusan = "";
            InputGender  = "";
            InputEmail   = "";
            SearchKeyword = "";
            SelectedStudent = null;
        }

        // ─── Validation ───────────────────────────────────────────────────────
        private bool ValidateInput()
        {
            if (string.IsNullOrWhiteSpace(InputNIM) ||
                string.IsNullOrWhiteSpace(InputNama) ||
                string.IsNullOrWhiteSpace(InputJurusan) ||
                string.IsNullOrWhiteSpace(InputGender))
            {
                MessageBox.Show("NIM, Nama, Jurusan, dan Gender wajib diisi!", "Peringatan",
                    MessageBoxButton.OK, MessageBoxImage.Warning);
                return false;
            }
            return true;
        }

        // ─── INotifyPropertyChanged ───────────────────────────────────────────
        public event PropertyChangedEventHandler? PropertyChanged;
        protected void OnPropertyChanged([CallerMemberName] string? name = null)
            => PropertyChanged?.Invoke(this, new PropertyChangedEventArgs(name));
    }
}
