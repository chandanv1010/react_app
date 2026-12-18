import { BrowserRouter, Routes, Route, Navigate } from "react-router"
import LoginPage from "./pages/LoginPage"
import DashboardPage from "./pages/DashboardPage"

function App() {
    return (
        // BrowserRouter: theo dõi địa chỉ trên thanh URL, phải bọc ngoài cùng
        <BrowserRouter>
            {/* Routes: xem URL hiện tại, chọn 1 Route khớp để hiển thị */}
            <Routes>
                {/* Vào "/" → chuyển sang /login (replace: không lưu "/" vào lịch sử Back) */}
                <Route path="/" element={<Navigate to="/login" replace />} />
                <Route path="/login" element={<LoginPage />} />
                <Route path="/dashboard" element={<DashboardPage />} />
            </Routes>
        </BrowserRouter>
    )
}

export default App
