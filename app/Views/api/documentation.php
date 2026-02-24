<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">API Documentation</h1>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-code me-2"></i>Employee API Endpoints
                    </h6>
                </div>
                <div class="card-body">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Base URL: <code>http://localhost:8081/api</code>
                    </div>
                    
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead class="bg-light">
                                <tr>
                                    <th>Method</th>
                                    <th>Endpoint</th>
                                    <th>Deskripsi</th>
                                    <th>Parameter</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/employees</code></td>
                                    <td>Mendapatkan semua data pegawai</td>
                                    <td>-</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/employees/{id}</code></td>
                                    <td>Mendapatkan data pegawai by ID</td>
                                    <td><code>id</code> (integer)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-primary">POST</span></td>
                                    <td><code>/employees</code></td>
                                    <td>Menambah pegawai baru</td>
                                    <td>
                                        <code>nip</code>, <code>name</code>, <code>email</code>, 
                                        <code>department_id</code>, <code>position_id</code>, <code>salary</code>
                                    </td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-warning">PUT</span></td>
                                    <td><code>/employees/{id}</code></td>
                                    <td>Mengupdate data pegawai</td>
                                    <td>Sama seperti POST</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-danger">DELETE</span></td>
                                    <td><code>/employees/{id}</code></td>
                                    <td>Menghapus pegawai</td>
                                    <td><code>id</code> (integer)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/employees/search/{keyword}</code></td>
                                    <td>Mencari pegawai</td>
                                    <td><code>keyword</code> (string)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/employees/department/{dept_id}</code></td>
                                    <td>Mendapatkan pegawai per department</td>
                                    <td><code>dept_id</code> (integer)</td>
                                </tr>
                                <tr>
                                    <td><span class="badge bg-success">GET</span></td>
                                    <td><code>/statistics</code></td>
                                    <td>Mendapatkan statistik pegawai</td>
                                    <td>-</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    
                    <h5 class="mt-4">📝 Contoh Response</h5>
                    <pre class="bg-light p-3 rounded">
{
    "status": 200,
    "error": false,
    "message": "Data pegawai berhasil diambil",
    "data": [
        {
            "id": 1,
            "nip": "EMP-001",
            "name": "John Doe",
            "email": "john@company.com",
            "department_name": "Information Technology",
            "position_name": "Developer",
            "salary": "5000000.00"
        }
    ],
    "total": 1
}
                    </pre>
                    
                    <h5 class="mt-4">🚀 Contoh Penggunaan dengan cURL</h5>
                    <pre class="bg-light p-3 rounded">
# Get all employees
curl -X GET http://localhost:8081/api/employees

# Get single employee
curl -X GET http://localhost:8081/api/employees/1

# Create new employee
curl -X POST http://localhost:8081/api/employees \
  -H "Content-Type: application/json" \
  -d '{
    "nip": "EMP-005",
    "name": "Test User",
    "email": "test@company.com",
    "department_id": 1,
    "position_id": 2,
    "salary": 6000000
  }'

# Update employee
curl -X PUT http://localhost:8081/api/employees/1 \
  -H "Content-Type: application/json" \
  -d '{
    "nip": "EMP-001",
    "name": "Updated Name",
    "email": "updated@company.com",
    "department_id": 1,
    "position_id": 2,
    "salary": 7500000
  }'

# Delete employee
curl -X DELETE http://localhost:8081/api/employees/1

# Search employees
curl -X GET http://localhost:8081/api/employees/search/john

# Get statistics
curl -X GET http://localhost:8081/api/statistics
                    </pre>
                </div>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>