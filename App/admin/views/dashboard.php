<div class="row g-4">

    <!-- Lịch hẹn hôm nay -->
    <div class="col-md-3">
        <div class="stat-box-new">
            <div class="icon-box bg-blue">
                <i class="bi bi-calendar-check"></i>
            </div>
            <h3><?= $stats['todayAppointments'] ?></h3>
            <p>Lịch hẹn hôm nay</p>
        </div>
    </div>

    <!-- Tổng khách hàng -->
    <div class="col-md-3">
        <div class="stat-box-new">
            <div class="icon-box bg-green">
                <i class="bi bi-people"></i>
            </div>
            <h3><?= $stats['customers'] ?></h3>
            <p>Tổng khách hàng</p>
        </div>
    </div>

    <div class="col-md-3">
        <div class="stat-box-new">
            <div class="icon-box bg-orange">
                <i class="bi bi-receipt"></i>
            </div>
            <h3><?= $stats['orders'] ?></h3>
            <p>Tổng đơn hàng</p>
        </div>
    </div>

    <!-- Tổng sản phẩm -->
    <div class="col-md-3">
        <div class="stat-box-new">
            <div class="icon-box bg-purple">
                <i class="bi bi-bag-check"></i>
            </div>
            <h3><?= $stats['products'] ?></h3>
            <p>Tổng sản phẩm</p>
        </div>
    </div>

</div>
<style>
    .stat-box-new {
    background: white;
    border-radius: 16px;
    padding: 25px;
    text-align: center;
    box-shadow: 0 5px 15px rgba(0,0,0,0.12);
    transition: 0.25s;
}

.stat-box-new:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.18);
}

.stat-box-new h3 {
    font-size: 34px;
    font-weight: 700;
    color: #0a8aff;
    margin-top: 10px;
}

.stat-box-new p {
    margin: 0;
    font-size: 15px;
    color: #555;
}

.icon-box {
    width: 70px;
    height: 70px;
    margin: 0 auto;
    border-radius: 12px;
    display:flex;
    justify-content:center;
    align-items:center;
    font-size: 32px;
    color:white;
}

/* Icon Colors */
.bg-blue   { background:#0a8aff; }
.bg-green  { background:#2ecc71; }
.bg-orange { background:#f39c12; }
.bg-purple { background:#9b59b6; }

</style>