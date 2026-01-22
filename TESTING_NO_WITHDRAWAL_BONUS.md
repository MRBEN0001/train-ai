# Testing No-Withdrawal Bonus System

## How to Test (Using System Date Change)

### Step 1: Complete Your Current Investment
1. **Check your current investment's `investment_end_date`**:
   ```sql
   SELECT id, amount, start_date, investment_end_date, status, roi 
   FROM investments 
   WHERE user_id = YOUR_USER_ID 
   ORDER BY id DESC 
   LIMIT 1;
   ```

2. **Set your laptop system date to the `investment_end_date`**:
   - Windows: Right-click on date/time → Adjust date/time → Change the date
   - Make sure to set it to the exact date of `investment_end_date`

3. **Run the payment command**:
   ```bash
   php artisan pay:investor
   ```

4. **Verify**:
   - ✅ ROI for the last day should be paid
   - ✅ Capital should be returned to your account balance
   - ✅ Investment status should change to `closed`
   - Check your account balance and earned_total in the database

### Step 2: Create Second Investment (Without Withdrawing)

1. **VERIFY NO WITHDRAWAL HISTORY**:
   ```sql
   SELECT * FROM withdrawals WHERE user_id = YOUR_USER_ID;
   ```
   This should return 0 rows (empty).

2. **Create a new investment** through the web interface:
   - Use any amount (e.g., $100)
   - The system will automatically:
     - Calculate ROI: 1% of amount = $1.00/day (for $100 investment)
     - Check if you have withdrawal history: NO
     - Count closed investments: Should be 1 (your first investment)
     - Add bonus: $0.5 × 1 = $0.5
     - **Total ROI stored**: $1.00 + $0.5 = **$1.50/day**
     - Give 100 AG tokens (once per month for no-withdrawal bonus)

3. **Check the investment record**:
   ```sql
   SELECT id, amount, roi, status, start_date, investment_end_date 
   FROM investments 
   WHERE user_id = YOUR_USER_ID 
   ORDER BY id DESC 
   LIMIT 1;
   ```
   - `roi` should show: **1.5** (for $100 investment)
   - `status` should be: `active`

4. **Check AG tokens**:
   ```sql
   SELECT * FROM ag_tokens 
   WHERE user_id = YOUR_USER_ID 
   ORDER BY created_at DESC;
   ```
   - Should see a record with:
     - `amount`: 100
     - `source`: `no_withdrawal_bonus`

5. **Check dashboard**:
   - AG Tokens Earned should show: **100 AG**
   - The investment should show the ROI includes bonus

### Step 3: Test Daily Payments (Second Investment)

1. **Set system date to tomorrow** (day after second investment start_date)

2. **Run payment**:
   ```bash
   php artisan pay:investor
   ```

3. **Verify**:
   - Should receive $1.50 (base $1.00 + bonus $0.50)
   - Check your account balance increased by $1.50
   - Check `earned_total` increased by $1.50

### Step 4: Complete Second Investment and Test Third Investment

1. **Set system date to second investment's `investment_end_date`**

2. **Run payment**:
   ```bash
   php artisan pay:investor
   ```
   - Should pay last day ROI ($1.50)
   - Should return capital ($100)
   - Should close investment (status = `closed`)

3. **Create third investment** (still no withdrawal):
   - Expected ROI: $1.00 (base) + $1.00 ($0.5 × 2 closed investments) = **$2.00/day**
   - Should receive another 100 AG tokens (if new month, otherwise won't duplicate in same month)

### Step 5: Test Withdrawal Stops Bonuses

1. **Make a withdrawal** (if you want to test that bonuses stop)
2. **Create a new investment**
3. **Verify**: ROI should be only $1.00 (base), no bonus, no AG tokens

---

## Expected Behavior Summary

| Investment # | Closed Investments Count | No Withdrawal History | Daily ROI (for $100) | AG Tokens |
|-------------|-------------------------|----------------------|---------------------|-----------|
| 1st | 0 | N/A | $1.00 (base) | 0 |
| 2nd | 1 | ✅ Yes | $1.50 ($1.00 + $0.50) | 100 (once per month) |
| 3rd | 2 | ✅ Yes | $2.00 ($1.00 + $1.00) | 100 (if new month) |
| 4th | 3 | ✅ Yes | $2.50 ($1.00 + $1.50) | 100 (if new month) |
| After withdrawal | Any | ❌ No | $1.00 (base only) | 0 |

---

## Important Notes

1. **AG Tokens are given once per month** - If you create multiple investments in the same month without withdrawing, you'll only get 100 AG tokens once that month.

2. **Bonus stacks per closed investment** - Each completed investment without withdrawal adds $0.5 to your next investment's daily ROI.

3. **Withdrawal resets everything** - Once you make a withdrawal, all bonuses stop for future investments.

4. **Date-based testing** - When you change your system date, make sure:
   - MySQL server is running
   - Clear Laravel config cache: `php artisan config:clear`
   - The system date change affects Carbon::today() which is what Laravel uses

---

## Quick Database Queries for Verification

```sql
-- Check your investments
SELECT id, amount, roi, status, start_date, investment_end_date, created_at 
FROM investments 
WHERE user_id = YOUR_USER_ID 
ORDER BY id;

-- Check withdrawals (should be empty for bonus to work)
SELECT * FROM withdrawals WHERE user_id = YOUR_USER_ID;

-- Check AG tokens earned
SELECT source, amount, created_at 
FROM ag_tokens 
WHERE user_id = YOUR_USER_ID 
ORDER BY created_at;

-- Check account balance and bonuses
SELECT balance, earned_total, ag_tokens, last_withdrawal_date, months_without_withdrawal 
FROM accounts 
WHERE user_id = YOUR_USER_ID;
```

