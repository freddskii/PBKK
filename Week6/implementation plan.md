# Implementation Plan — Week 6 (Student Registration + SQL Server)

Covers two modules:
- **Lab 1**: Build the `StudentRegistrationDB` database (SQL Server)
- **Lab 2**: WPF app that reads the data with ADO.NET and shows it in a DataGrid

Target result:

```
WPF (MainWindow + DataGrid)
   ↓
StudentRepository (ADO.NET: SqlConnection → SqlCommand → SqlDataReader)
   ↓
SQL Server → StudentRegistrationDB → Programs (1) ── (N) Students
```

> Note: WPF only runs on Windows. Run and test in **Visual Studio on Windows**, not in WSL.

## Files already prepared in this folder

```
Week6/
├── implementation plan.md          ← this file
├── sql/StudentRegistrationDB.sql   ← full Lab 1 script (run it in Visual Studio, Part 1)
└── StudentRegistration/            ← full Lab 2 WPF project (open the .csproj in Visual Studio, Part 2)
    ├── Models/Student.cs, Program.cs
    ├── Repositories/StudentRepository.cs
    ├── MainWindow.xaml(.cs), App.xaml(.cs)
    └── StudentRegistration.csproj  (net8.0-windows + Microsoft.Data.SqlClient already referenced)
```

The code is already written and compiles (`dotnet build` OK). You still need to do the things only Windows can do:
create the database (Part 1), then run the app (Part 2). The code listings below are kept for reference/explanation.

---

## Part 0 — Setting up SQL Server with Visual Studio

**Chosen route: Option A (LocalDB inside Visual Studio).** The project's connection string is already set to it.
Option B is only a fallback if you want to follow the module's SSMS instructions literally.

### Option A (default, uses only Visual Studio) — LocalDB

Visual Studio ships a small SQL Server called **LocalDB**. This is most likely what you used before.

1. Open **Visual Studio Installer** → **Modify** on your VS install.
2. Make sure the **".NET desktop development"** workload is checked.
   In the right panel ("Installation details") make sure **"SQL Server Express LocalDB"** is checked
   (it's also included in the **"Data storage and processing"** workload).
3. Click **Modify** and wait.
4. In Visual Studio: **View → SQL Server Object Explorer**.
5. Expand **SQL Server** → you should see `(localdb)\MSSQLLocalDB`. Expand it → **Databases**.
   - If it's not there: click the **Add SQL Server** button (plug icon) → **Local** → choose `MSSQLLocalDB` → Connect.
6. Right-click `(localdb)\MSSQLLocalDB` → **New Query...** → this is where you run all SQL in Part 1.
   Run with **Ctrl+Shift+E** (or the green ▶ Execute button).

Server name to use everywhere: **`(localdb)\MSSQLLocalDB`**

Connection string:
```
Server=(localdb)\MSSQLLocalDB;Database=StudentRegistrationDB;Trusted_Connection=True;TrustServerCertificate=True;
```

Quick check from a terminal (optional): `sqllocaldb info` → should list `MSSQLLocalDB`. If it's stopped: `sqllocaldb start MSSQLLocalDB`.

### Option B (what the module describes) — SQL Server Express + SSMS

1. Download **SQL Server Express** (or Developer) from Microsoft → run as Administrator.
2. Choose **Custom** / **New SQL Server standalone installation**.
3. Feature Selection: check **Database Engine Services**.
4. Instance: **Named instance = `SQLEXPRESS`**.
5. Authentication: **Windows Authentication**.
6. Install **SSMS** afterwards. Connect with:
   | Field | Value |
   |---|---|
   | Server type | Database Engine |
   | Server name | `.\SQLEXPRESS` |
   | Authentication | Windows Authentication |

You can **also** use this instance from inside Visual Studio: **View → SQL Server Object Explorer → Add SQL Server → Server name `.\SQLEXPRESS`** → Connect. Then right-click → New Query.

Connection string (same as module):
```
Server=.\SQLEXPRESS;Database=StudentRegistrationDB;Trusted_Connection=True;TrustServerCertificate=True;
```

> The only difference between A and B in code is the `Server=` part. Everything else is identical.

---

## Part 1 — Lab 1: Create the database

The script is already saved as **`sql/StudentRegistrationDB.sql`** (the module asks you to submit it).

**How to run it in Visual Studio:**
1. Open **View → SQL Server Object Explorer** → right-click `(localdb)\MSSQLLocalDB` → **New Query...**
2. Open the file (**File → Open → File...** → `sql/StudentRegistrationDB.sql`), copy its content into the query window
   (or open the file, then use the toolbar's **Connect** button and pick `(localdb)\MSSQLLocalDB`).
3. Run it **section by section** (select lines → **Ctrl+Shift+E**). Run `CREATE DATABASE` first, then the rest.
4. Refresh the **Databases** node in SQL Server Object Explorer → `StudentRegistrationDB` should appear.
   Right-click the `dbo.Students` table → **View Data** for the screenshot.

The script content (for reference):

```sql
-- 1. Create & use database
CREATE DATABASE StudentRegistrationDB;
GO
USE StudentRegistrationDB;
GO
SELECT DB_NAME() AS CurrentDatabase;

-- 2. Programs table
CREATE TABLE Programs
(
    ProgramId   INT IDENTITY(1,1) CONSTRAINT PK_Programs PRIMARY KEY,
    ProgramCode VARCHAR(20)  NOT NULL CONSTRAINT UQ_Programs_ProgramCode UNIQUE,
    ProgramName VARCHAR(100) NOT NULL,
    IsActive    BIT          NOT NULL CONSTRAINT DF_Programs_IsActive DEFAULT 1,
    CreatedAt   DATETIME2    NOT NULL CONSTRAINT DF_Programs_CreatedAt DEFAULT SYSDATETIME()
);
GO

INSERT INTO Programs (ProgramCode, ProgramName) VALUES
('TI',  'Teknik Informatika'),
('SI',  'Sistem Informasi'),
('MNJ', 'Manajemen'),
('TE',  'Teknik Elektro'),
('DKV', 'Desain Komunikasi Visual');
GO
SELECT * FROM Programs;

-- 3. Students table (FK → Programs, 1:N)
CREATE TABLE Students
(
    StudentId   INT IDENTITY(1,1) CONSTRAINT PK_Students PRIMARY KEY,
    NIM         VARCHAR(20)  NOT NULL CONSTRAINT UQ_Students_NIM UNIQUE,
    Name        VARCHAR(100) NOT NULL,
    ProgramId   INT          NOT NULL,
    BirthDate   DATE         NULL,
    Address     VARCHAR(250) NULL,
    PhoneNumber VARCHAR(20)  NULL,
    CreatedAt   DATETIME2    NOT NULL CONSTRAINT DF_Students_CreatedAt DEFAULT SYSDATETIME(),
    UpdatedAt   DATETIME2    NULL,
    CONSTRAINT FK_Students_Programs FOREIGN KEY (ProgramId) REFERENCES Programs(ProgramId)
);
GO

INSERT INTO Students (NIM, Name, ProgramId, BirthDate, Address, PhoneNumber) VALUES
('20231001', 'Ahmad Rizki',   1, '2003-03-12', 'Jl. Merdeka No. 123, Surabaya',   '081234567890'),
('20231002', 'Siti Aisyah',   2, '2004-07-21', 'Jl. Diponegoro No. 45, Surabaya', '082233445566'),
('20231003', 'Budi Santoso',  1, '2003-11-05', 'Jl. Ahmad Yani No. 10, Surabaya', '081355667788'),
('20231004', 'Citra Lestari', 3, '2004-01-18', 'Jl. Darmo No. 20, Surabaya',      '089900112233'),
('20231005', 'Dimas Prayoga', 4, '2003-09-27', 'Jl. Raya ITS, Surabaya',          '081288776655');
GO
SELECT * FROM Students;

-- 4. JOIN
SELECT s.StudentId, s.NIM, s.Name, p.ProgramCode, p.ProgramName, s.BirthDate, s.PhoneNumber
FROM Students s
INNER JOIN Programs p ON s.ProgramId = p.ProgramId;

-- 5. Constraint tests (BOTH must FAIL — that's the expected result)
-- FK test: ProgramId 99 doesn't exist
INSERT INTO Students (NIM, Name, ProgramId) VALUES ('20231099', 'Test Student', 99);
-- UNIQUE test: NIM already exists
INSERT INTO Students (NIM, Name, ProgramId) VALUES ('20231001', 'Mahasiswa Duplikat', 1);

-- 6. Query challenges
SELECT * FROM Students;

SELECT s.NIM, s.Name, p.ProgramName
FROM Students s INNER JOIN Programs p ON s.ProgramId = p.ProgramId
WHERE p.ProgramCode = 'TI';

SELECT COUNT(*) AS TotalMahasiswa FROM Students;

SELECT p.ProgramName, COUNT(s.StudentId) AS JumlahMahasiswa
FROM Programs p LEFT JOIN Students s ON p.ProgramId = s.ProgramId
GROUP BY p.ProgramId, p.ProgramName;

-- 7. Mini assignment: 3 new students (TI = 1, SI = 2, TE = 4)
INSERT INTO Students (NIM, Name, ProgramId, BirthDate, Address, PhoneNumber) VALUES
('20231006', 'Eka Putra',     1, '2004-02-10', 'Jl. Kertajaya No. 5, Surabaya', '081211112222'),
('20231007', 'Fitri Handayani', 2, '2003-12-01', 'Jl. Manyar No. 8, Surabaya',  '081233334444'),
('20231008', 'Gilang Ramadhan', 4, '2004-05-15', 'Jl. Keputih No. 3, Surabaya', '081255556666');
GO

SELECT s.NIM, s.Name, p.ProgramName, s.BirthDate, s.PhoneNumber
FROM Students s INNER JOIN Programs p ON s.ProgramId = p.ProgramId
ORDER BY s.Name;
```

> Tip: run section by section (highlight the lines → Execute). The two constraint-test INSERTs are supposed to error — screenshot the error message.

**Lab 1 screenshots to submit:**
1. SQL Server connected (Object Explorer showing the server)
2. `StudentRegistrationDB` in the Databases list
3. `SELECT * FROM Programs`
4. `SELECT * FROM Students`
5. JOIN result (the final `ORDER BY s.Name` query)
6. + the `StudentRegistrationDB.sql` file

---

## Part 2 — Lab 2: WPF + ADO.NET

### Step 1 — Open the project (already created)
Visual Studio → **File → Open → Project/Solution...** → pick `StudentRegistration/StudentRegistration.csproj`.
(If you would rather create it yourself as the module says: **Create a new project → WPF Application → `StudentRegistration` → .NET 8**, then copy the files in.)

### Step 2 — SQL client package
`Microsoft.Data.SqlClient` is already referenced in the `.csproj`; Visual Studio restores it automatically on open/build.
Check under **Dependencies → Packages** in Solution Explorer. (Manual way: **Tools → NuGet Package Manager → Manage NuGet Packages for Solution**.)

### Step 3 — Final folder structure
```
StudentRegistration
├── Models
│   ├── Student.cs
│   └── Program.cs
├── Repositories
│   └── StudentRepository.cs
├── MainWindow.xaml
├── MainWindow.xaml.cs
├── App.xaml / App.xaml.cs
└── StudentRegistration.csproj
```
Create folders with right-click project → **Add → New Folder**; classes with right-click folder → **Add → Class**.

### Step 4 — `Models/Student.cs`
```csharp
namespace StudentRegistration.Models;

public class Student
{
    public int StudentId { get; set; }
    public string NIM { get; set; } = string.Empty;
    public string Name { get; set; } = string.Empty;
    public int ProgramId { get; set; }
    public string ProgramName { get; set; } = string.Empty; // from JOIN
    public DateTime? BirthDate { get; set; }
    public string Address { get; set; } = string.Empty;
    public string PhoneNumber { get; set; } = string.Empty;
    public DateTime CreatedAt { get; set; }
    public DateTime? UpdatedAt { get; set; }
}
```

### Step 5 — `Models/Program.cs`
(This is the "Program Studi" model, not the app entry point.)
```csharp
namespace StudentRegistration.Models;

public class Program
{
    public int ProgramId { get; set; }
    public string ProgramCode { get; set; } = string.Empty;
    public string ProgramName { get; set; } = string.Empty;
    public bool IsActive { get; set; }
}
```

### Step 6 — `Repositories/StudentRepository.cs`
Change the `Server=` part depending on Option A or B from Part 0.
```csharp
using Microsoft.Data.SqlClient;
using StudentRegistration.Models;

namespace StudentRegistration.Repositories;

public class StudentRepository
{
    // Option A (LocalDB):   Server=(localdb)\MSSQLLocalDB;
    // Option B (Express):   Server=.\SQLEXPRESS;
    private readonly string _connectionString =
        @"Server=(localdb)\MSSQLLocalDB;
          Database=StudentRegistrationDB;
          Trusted_Connection=True;
          TrustServerCertificate=True;";

    public List<Student> GetAll()
    {
        var students = new List<Student>();

        const string sql = """
            SELECT s.StudentId, s.NIM, s.Name, s.ProgramId, p.ProgramName,
                   s.BirthDate, s.Address, s.PhoneNumber, s.CreatedAt, s.UpdatedAt
            FROM Students s
            INNER JOIN Programs p ON s.ProgramId = p.ProgramId
            ORDER BY s.StudentId;
            """;

        using var connection = new SqlConnection(_connectionString);
        using var command = new SqlCommand(sql, connection);
        connection.Open();
        using var reader = command.ExecuteReader();

        while (reader.Read())
        {
            students.Add(new Student
            {
                StudentId   = reader.GetInt32(reader.GetOrdinal("StudentId")),
                NIM         = reader.GetString(reader.GetOrdinal("NIM")),
                Name        = reader.GetString(reader.GetOrdinal("Name")),
                ProgramId   = reader.GetInt32(reader.GetOrdinal("ProgramId")),
                ProgramName = reader.GetString(reader.GetOrdinal("ProgramName")),
                BirthDate   = reader.IsDBNull(reader.GetOrdinal("BirthDate"))
                                ? null : reader.GetDateTime(reader.GetOrdinal("BirthDate")),
                Address     = reader.IsDBNull(reader.GetOrdinal("Address"))
                                ? string.Empty : reader.GetString(reader.GetOrdinal("Address")),
                PhoneNumber = reader.IsDBNull(reader.GetOrdinal("PhoneNumber"))
                                ? string.Empty : reader.GetString(reader.GetOrdinal("PhoneNumber")),
                CreatedAt   = reader.GetDateTime(reader.GetOrdinal("CreatedAt")),
                UpdatedAt   = reader.IsDBNull(reader.GetOrdinal("UpdatedAt"))
                                ? null : reader.GetDateTime(reader.GetOrdinal("UpdatedAt"))
            });
        }

        return students;
    }
}
```

### Step 7 — `MainWindow.xaml`
Title + Refresh button on top, DataGrid below.
```xml
<Window x:Class="StudentRegistration.MainWindow"
        xmlns="http://schemas.microsoft.com/winfx/2006/xaml/presentation"
        xmlns:x="http://schemas.microsoft.com/winfx/2006/xaml"
        Title="Student Registration" Height="500" Width="900">
    <Grid Margin="20">
        <Grid.RowDefinitions>
            <RowDefinition Height="Auto"/>
            <RowDefinition Height="*"/>
        </Grid.RowDefinitions>

        <StackPanel Orientation="Horizontal" Margin="0,0,0,15">
            <TextBlock Text="Student Registration" FontSize="26" FontWeight="Bold"/>
            <Button Content="Refresh" Width="100" Margin="30,0,0,0" Click="RefreshButton_Click"/>
        </StackPanel>

        <DataGrid x:Name="StudentDataGrid" Grid.Row="1"
                  AutoGenerateColumns="False" IsReadOnly="True" CanUserAddRows="False">
            <DataGrid.Columns>
                <DataGridTextColumn Header="ID"            Binding="{Binding StudentId}"   Width="60"/>
                <DataGridTextColumn Header="NIM"           Binding="{Binding NIM}"         Width="100"/>
                <DataGridTextColumn Header="Nama"          Binding="{Binding Name}"        Width="180"/>
                <DataGridTextColumn Header="Program Studi" Binding="{Binding ProgramName}" Width="180"/>
                <DataGridTextColumn Header="Tanggal Lahir" Binding="{Binding BirthDate, StringFormat=dd/MM/yyyy}" Width="120"/>
                <DataGridTextColumn Header="No. Telepon"   Binding="{Binding PhoneNumber}" Width="140"/>
            </DataGrid.Columns>
        </DataGrid>
    </Grid>
</Window>
```

### Step 8 — `MainWindow.xaml.cs`
```csharp
using System.Windows;
using StudentRegistration.Repositories;

namespace StudentRegistration;

public partial class MainWindow : Window
{
    private readonly StudentRepository _studentRepository;

    public MainWindow()
    {
        InitializeComponent();
        _studentRepository = new StudentRepository();
        LoadStudents();
    }

    private void LoadStudents()
    {
        try
        {
            StudentDataGrid.ItemsSource = _studentRepository.GetAll();
        }
        catch (Exception ex)
        {
            MessageBox.Show(ex.Message, "Database Error",
                MessageBoxButton.OK, MessageBoxImage.Error);
        }
    }

    private void RefreshButton_Click(object sender, RoutedEventArgs e)
    {
        LoadStudents();
    }
}
```

### Step 9 — Run
Make sure Part 1 is done (the database exists), then press **F5** in Visual Studio. The window should open and show the students in the DataGrid.
Test Refresh: insert a new row in the DB via a query window → click **Refresh** → new row appears.

### Optional — Mini challenges (Lab 2, section AA)
Only if you want the extra points:
1. Add `Address` column: `<DataGridTextColumn Header="Alamat" Binding="{Binding Address}" Width="250"/>`
2. Add `CreatedAt` column: `<DataGridTextColumn Header="Dibuat" Binding="{Binding CreatedAt}" Width="150"/>`
3. Total students: add a `GetCount()` method in the repository using `SELECT COUNT(*) FROM Students` with `command.ExecuteScalar()`, and show it in a `TextBlock` next to the Refresh button (update it inside `LoadStudents()`).

---

## Troubleshooting

| Problem | Fix |
|---|---|
| "A network-related or instance-specific error..." | Wrong `Server=` in the connection string. Use the exact server name you connect with in SSMS / SQL Server Object Explorer. |
| "Cannot open database StudentRegistrationDB" | DB was created on a different server (e.g. in LocalDB but app points to SQLEXPRESS), or the name is misspelled. |
| LocalDB not starting | Run `sqllocaldb start MSSQLLocalDB` in a Windows terminal. |
| SQLEXPRESS not reachable | Win+R → `services.msc` → start **SQL Server (SQLEXPRESS)**. |
| `SqlConnection` not found | `Microsoft.Data.SqlClient` NuGet package not installed / missing `using Microsoft.Data.SqlClient;`. |
| DataGrid empty but no error | Run the JOIN query directly in the query window — if it returns 0 rows, the data wasn't inserted. |

---

## Final checklist

**Lab 1 (database)**
- [ ] SQL Server running (LocalDB or SQLEXPRESS) and connected
- [ ] `StudentRegistrationDB` created
- [ ] `Programs` + `Students` tables with PK, UNIQUE, FK
- [ ] Sample data inserted (5 programs, 5 + 3 students)
- [ ] FK and UNIQUE tests fail as expected
- [ ] SELECT / JOIN / WHERE / COUNT / GROUP BY queries run
- [ ] Screenshots + `StudentRegistrationDB.sql`

**Lab 2 (WPF)**
- [ ] WPF project `StudentRegistration`
- [ ] `Models/Student.cs`, `Models/Program.cs`
- [ ] `Microsoft.Data.SqlClient` installed
- [ ] `Repositories/StudentRepository.cs` with connection string, `SqlConnection`, `SqlCommand`, `SqlDataReader`, returns `List<Student>`
- [ ] `MainWindow.xaml` with DataGrid + Refresh button
- [ ] Data from SQL Server shows in the DataGrid
