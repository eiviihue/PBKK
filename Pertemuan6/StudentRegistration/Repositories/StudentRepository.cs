using Microsoft.Data.SqlClient;
using StudentRegistration.Models;

namespace StudentRegistration.Repositories;

public class StudentRepository
{
    private readonly string _connectionString =
        @"Server=(localdb)\MSSQLLocalDB;
          Database=StudentRegistrationDB;
          Trusted_Connection=True;
          TrustServerCertificate=True;";

    public List<Student> GetAll(int? programIdFilter = null)
    {
        var students = new List<Student>();

        const string baseSql = """
            SELECT
                s.StudentId,
                s.NIM,
                s.Name,
                s.ProgramId,
                p.ProgramCode,
                p.ProgramName,
                s.BirthDate,
                s.Address,
                s.PhoneNumber,
                s.CreatedAt,
                s.UpdatedAt
            FROM Students s
            INNER JOIN Programs p
                ON s.ProgramId = p.ProgramId
            """;

        string sql = programIdFilter.HasValue && programIdFilter.Value > 0
            ? baseSql + "\nWHERE s.ProgramId = @ProgramId\nORDER BY s.StudentId;"
            : baseSql + "\nORDER BY s.StudentId;";

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        if (programIdFilter.HasValue && programIdFilter.Value > 0)
        {
            command.Parameters.AddWithValue("@ProgramId", programIdFilter.Value);
        }

        connection.Open();
        using var reader = command.ExecuteReader();

        while (reader.Read())
        {
            students.Add(new Student
            {
                StudentId = reader.GetInt32(reader.GetOrdinal("StudentId")),
                NIM = reader.GetString(reader.GetOrdinal("NIM")),
                Name = reader.GetString(reader.GetOrdinal("Name")),
                ProgramId = reader.GetInt32(reader.GetOrdinal("ProgramId")),
                ProgramCode = reader.GetString(reader.GetOrdinal("ProgramCode")),
                ProgramName = reader.GetString(reader.GetOrdinal("ProgramName")),
                BirthDate = reader.IsDBNull(reader.GetOrdinal("BirthDate"))
                    ? null
                    : reader.GetDateTime(reader.GetOrdinal("BirthDate")),
                Address = reader.IsDBNull(reader.GetOrdinal("Address"))
                    ? string.Empty
                    : reader.GetString(reader.GetOrdinal("Address")),
                PhoneNumber = reader.IsDBNull(reader.GetOrdinal("PhoneNumber"))
                    ? string.Empty
                    : reader.GetString(reader.GetOrdinal("PhoneNumber")),
                CreatedAt = reader.GetDateTime(reader.GetOrdinal("CreatedAt")),
                UpdatedAt = reader.IsDBNull(reader.GetOrdinal("UpdatedAt"))
                    ? null
                    : reader.GetDateTime(reader.GetOrdinal("UpdatedAt"))
            });
        }

        return students;
    }

    public List<Program> GetPrograms()
    {
        var programs = new List<Program>();

        const string sql = """
            SELECT
                p.ProgramId,
                p.ProgramCode,
                p.ProgramName,
                p.IsActive,
                COUNT(s.StudentId) AS StudentCount
            FROM Programs p
            LEFT JOIN Students s
                ON p.ProgramId = s.ProgramId
            WHERE p.IsActive = 1
            GROUP BY p.ProgramId, p.ProgramCode, p.ProgramName, p.IsActive
            ORDER BY p.ProgramId;
            """;

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        connection.Open();
        using var reader = command.ExecuteReader();

        while (reader.Read())
        {
            programs.Add(new Program
            {
                ProgramId = reader.GetInt32(reader.GetOrdinal("ProgramId")),
                ProgramCode = reader.GetString(reader.GetOrdinal("ProgramCode")),
                ProgramName = reader.GetString(reader.GetOrdinal("ProgramName")),
                IsActive = reader.GetBoolean(reader.GetOrdinal("IsActive")),
                StudentCount = reader.GetInt32(reader.GetOrdinal("StudentCount"))
            });
        }

        return programs;
    }

    public int GetTotalCount()
    {
        const string sql = "SELECT COUNT(*) FROM Students;";

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        connection.Open();
        return Convert.ToInt32(command.ExecuteScalar());
    }

    public void Insert(Student student)
    {
        const string sql = """
            INSERT INTO Students (NIM, Name, ProgramId, BirthDate, Address, PhoneNumber)
            VALUES (@NIM, @Name, @ProgramId, @BirthDate, @Address, @PhoneNumber);
            """;

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        command.Parameters.AddWithValue("@NIM", student.NIM);
        command.Parameters.AddWithValue("@Name", student.Name);
        command.Parameters.AddWithValue("@ProgramId", student.ProgramId);
        command.Parameters.AddWithValue("@BirthDate", (object?)student.BirthDate ?? DBNull.Value);
        command.Parameters.AddWithValue("@Address", string.IsNullOrWhiteSpace(student.Address) ? DBNull.Value : student.Address);
        command.Parameters.AddWithValue("@PhoneNumber", string.IsNullOrWhiteSpace(student.PhoneNumber) ? DBNull.Value : student.PhoneNumber);

        connection.Open();
        command.ExecuteNonQuery();
    }

    public void Update(Student student)
    {
        const string sql = """
            UPDATE Students
            SET NIM = @NIM,
                Name = @Name,
                ProgramId = @ProgramId,
                BirthDate = @BirthDate,
                Address = @Address,
                PhoneNumber = @PhoneNumber,
                UpdatedAt = SYSDATETIME()
            WHERE StudentId = @StudentId;
            """;

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        command.Parameters.AddWithValue("@StudentId", student.StudentId);
        command.Parameters.AddWithValue("@NIM", student.NIM);
        command.Parameters.AddWithValue("@Name", student.Name);
        command.Parameters.AddWithValue("@ProgramId", student.ProgramId);
        command.Parameters.AddWithValue("@BirthDate", (object?)student.BirthDate ?? DBNull.Value);
        command.Parameters.AddWithValue("@Address", string.IsNullOrWhiteSpace(student.Address) ? DBNull.Value : student.Address);
        command.Parameters.AddWithValue("@PhoneNumber", string.IsNullOrWhiteSpace(student.PhoneNumber) ? DBNull.Value : student.PhoneNumber);

        connection.Open();
        command.ExecuteNonQuery();
    }

    public void Delete(int studentId)
    {
        const string sql = "DELETE FROM Students WHERE StudentId = @StudentId;";

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);

        command.Parameters.AddWithValue("@StudentId", studentId);

        connection.Open();
        command.ExecuteNonQuery();
    }
}
