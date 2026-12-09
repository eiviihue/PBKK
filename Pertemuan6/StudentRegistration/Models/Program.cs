namespace StudentRegistration.Models;

public class Program
{
    public int ProgramId { get; set; }
    public string ProgramCode { get; set; } = string.Empty;
    public string ProgramName { get; set; } = string.Empty;
    public bool IsActive { get; set; }
    public int StudentCount { get; set; }

    public string DisplayName => $"{ProgramCode} - {ProgramName}";
}
