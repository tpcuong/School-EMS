# TODO
php artisan migrate:fresh --seed

1.MVC (Model – View – Controller)
Model → định nghĩa dữ liệu + quan hệ DB
Controller → xử lý request, validate, query, business logic
View (Blade + Alpine.js) → hiển thị UI + xử lý tương tác front-end

Validate kiểm tra dữ liệu đầu vào
Request: nhận dữ liệu người dùng gửi lên (query string hoặc form input)
Query: xây dựng/đọc dữ liệu từ DB bằng Eloquent/Query Builder (lọc, sort, paginate...)
Business logic: phần “luật nghiệp vụ” xử lý sau khi dữ liệu đã đúng.

2.Casting – $casts
DB → Object (Enum / Carbon)
Giúp code sạch, không cần parse tay

3.Mass Assignment – $fillable
Cho phép create() / update() các field này
Chặn user ghi lung tung dữ liệu

4.Relationship
belongsTo:  Model hiện tại giữ foreign key
hasMany: Một → Nhiều
belongsToMany (pivot): Quan hệ N–N

5.Flow controller chuẩn Laravel
Request → Validate → Query/Logic → Save DB → Return view/redirect
Validate dữ liệu: Chặn dữ liệu lỗi ngay từ đầu

6.Query builder nâng cao
when(): Thêm điều kiện nếu có input.
whereHas(): Query thông qua quan hệ.
Group where: Tránh lỗi logic khi dùng orWhere.

7.Pagination

Lấy dữ liệu từ request (search, filter, id, form data)
Xác thực / phân quyền bằng Auth, Gate, abort_if, hoặc scope theo user hiện tại.
Query dữ liệu bằng Eloquent (with, where, whereHas, when, paginate).
Ghi dữ liệu (create, update, delete, attach, sync, detach).
Redirect hoặc return view.


attach(...): gắn thêm liên kết mới giữa phiếu và thiết bị.
sync(...): đồng bộ lại toàn bộ liên kết theo dữ liệu mới.
detach(...): gỡ liên kết hiện có.