<style>
    body { margin: 0; font-family: Arial, sans-serif; background: #f4f6f9; }
    .header { height: 280px; background: linear-gradient(135deg, #3b82f6, #1e40af); border-bottom-left-radius: 60% 20%; }
    .card { width: 360px; margin: -140px auto 40px; background: #fff; padding: 30px 20px; border-radius: 12px; text-align: center; box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .logo { height: 85px; background: #fff; border-radius: 14px; margin: -70px auto 10px; display: flex; align-items: center; justify-content: center; overflow: hidden; box-shadow: 0 8px 20px rgba(0,0,0,0.15); }
    h2 { margin: 5px 0; }
    .amount { font-size: 28px; margin: 20px 0; font-weight: bold; }
    input { width: 90%; padding: 10px; margin: 8px 0; border-radius: 6px; border: 1px solid #ddd; font-size: 14px; }
    button { width: 95%; padding: 12px; background: #3b82f6; border: none; color: #fff; border-radius: 6px; margin-top: 10px; cursor: pointer; font-weight: 600; font-size: 15px; }
    button:hover { background: #2563eb; }
    button:disabled { background: #93c5fd; cursor: not-allowed; }
    .security-row { display: flex; justify-content: center; align-items: center; gap: 14px; margin-top: 16px; padding-top: 14px; border-top: 1px solid #f0f0f0; flex-wrap: wrap; }
    .sec-item { display: flex; align-items: center; gap: 4px; font-size: 11px; color: #555; font-weight: 500; white-space: nowrap; }
    .sec-item svg { width: 13px; height: 13px; color: #16a34a; flex-shrink: 0; }
    @media (max-width: 420px) {
        .card { width: calc(100% - 32px); margin: -120px auto 30px; padding: 24px 16px; box-sizing: border-box; }
        .header { height: 240px; }
        .security-row { gap: 10px; }
        .sec-item { font-size: 10.5px; }
    }
</style>
