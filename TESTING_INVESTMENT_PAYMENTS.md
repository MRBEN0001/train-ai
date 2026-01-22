# Testing Investment Payment System

## Quick Test (Test Immediately)

### Option 1: Manually Run Payment Command
Run this command to process payments immediately:
```bash
php artisan pay:investor
```

### Option 2: Adjust Investment Date for Testing
If you want to test right now without waiting, you can temporarily adjust the investment's `next_payment_date` to today:

1. Go to Admin Panel → Investments
2. Find your investment
3. Edit it and set `next_payment_date` to today's date
4. Run: `php artisan pay:investor`
5. Check your wallet balance - it should increase by 1% of investment amount

## How to Verify It Works for 30 Days

### Method 1: Check Investment Dates
1. Go to Admin Panel → Investments
2. Check your investment:
   - `start_date`: When investment started
   - `investment_end_date`: Should be 30 days after start_date
   - `next_payment_date`: Should be tomorrow after first payment
   - `last_payment_date`: Should update after each payment

### Method 2: Monitor Daily Payments
Run this command daily (or set up cron):
```bash
php artisan pay:investor
```

After each run, check:
- Wallet balance increases by 1% daily
- `last_payment_date` updates
- `next_payment_date` moves to tomorrow
- `working_days_paid` increments

### Method 3: Verify 30-Day Logic
After 30 days:
- Investment should automatically close
- Capital should be returned to wallet
- Investment status should change to "Closed"

## Setting Up Automatic Daily Payments

### For Development (Windows):
1. Open Task Scheduler
2. Create Basic Task
3. Set trigger: Daily at specific time
4. Action: Start a program
5. Program: `php`
6. Arguments: `C:\laravelProjects\bit-fi\artisan pay:investor`
7. Start in: `C:\laravelProjects\bit-fi`

### For Production (Linux):
Add to crontab:
```bash
* * * * * cd /path-to-project && php artisan schedule:run >> /dev/null 2>&1
```

Or set specific time:
```bash
0 0 * * * cd /path-to-project && php artisan pay:investor >> /dev/null 2>&1
```

## Testing Checklist

- [ ] Investment created successfully
- [ ] First payment received (1% of investment)
- [ ] Wallet balance increased
- [ ] `last_payment_date` updated
- [ ] `next_payment_date` set to tomorrow
- [ ] Second payment received next day
- [ ] Payments continue for 30 days
- [ ] After 30 days, capital returned
- [ ] Investment status changed to "Closed"

