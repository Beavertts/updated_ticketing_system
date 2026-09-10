# Trending Issues Auto-Escalation System

## Overview
Automatically escalate ticket priority when the same help topic or similar subject is reported multiple times by different users within a time window.

## How It Works

### 1. Occurrence Tracking
Every ticket created is recorded with:
- **Help Topic ID** - Which help topic was selected
- **Subject Hash** - MD5 hash of normalized subject (for pattern matching)
- **Subject Normalized** - Lowercase, no special chars, trimmed
- **User ID** - Who created it
- **Timestamp** - When it was created

### 2. Trend Detection
When a new ticket is created, the system checks:

**Help Topic Trending:**
- Count: How many DIFFERENT users reported this help topic recently?
- Time Window: Within last X hours
- Threshold: If count >= threshold, escalate priority

**Subject Pattern Trending:**
- Normalize new subject: "cant login" → "cant login"
- Count: How many DIFFERENT users reported similar subjects?
- Time Window: Within last X hours
- Threshold: If count >= threshold, escalate priority

### 3. Priority Escalation
If trending threshold is reached:
- Compare trend priority vs keyword priority
- Use HIGHEST priority
- Mark ticket as `escalated_by_trend = TRUE`
- Store reason for escalation

## Default Escalation Rules

| Rule Type | Count | Time Window | Escalate To | Description |
|-----------|-------|-------------|-------------|-------------|
| Help Topic | 5+ | 24 hours | **HIGH** | Same issue category reported 5+ times |
| Help Topic | 10+ | 24 hours | **URGENT** | Same issue category reported 10+ times |
| Subject Pattern | 3+ | 12 hours | **HIGH** | Similar subject 3+ times in 12h |
| Subject Pattern | 5+ | 24 hours | **URGENT** | Similar subject 5+ times in 24h |

## Examples

### Example 1: Help Topic Trending
```
8:00 AM - User A creates ticket: "Cannot login" (Help Topic: Account Issues) → Medium
9:00 AM - User B creates ticket: "Login problem" (Help Topic: Account Issues) → Medium
10:00 AM - User C creates ticket: "Can't access account" (Help Topic: Account Issues) → Medium
11:00 AM - User D creates ticket: "Login error" (Help Topic: Account Issues) → Medium
12:00 PM - User E creates ticket: "Cannot sign in" (Help Topic: Account Issues) → HIGH ✨

Why? 5 different users reported "Account Issues" in 24 hours → Escalated to HIGH
```

### Example 2: Subject Pattern Trending
```
2:00 PM - User A: "payment failed" → Medium
2:30 PM - User B: "payment failed" → Medium
3:00 PM - User C: "payment failed" → HIGH ✨

Why? 3 different users reported similar subject "payment failed" in 12 hours → Escalated to HIGH
```

### Example 3: Combined Escalation
```
Ticket: "System is down - urgent"
- Keyword Match: "down", "urgent" → URGENT (from keyword rules)
- Help Topic Trend: 3 users reported this topic → HIGH
- Final Priority: URGENT (keyword priority higher)
- Flags: auto_priority=TRUE, escalated_by_trend=FALSE
```

```
Ticket: "Need help with application"
- Keyword Match: None → MEDIUM (default)
- Help Topic Trend: 5 users reported "Applications" → HIGH  
- Final Priority: HIGH (trend escalation)
- Flags: auto_priority=FALSE, escalated_by_trend=TRUE
```

## Admin Panel Features

### Trending Dashboard
Admins can view:
- **Top Trending Help Topics** (last 24h)
  - "Account Issues" - 12 tickets from 8 users
  - "Payment Problems" - 7 tickets from 5 users
  
- **Top Trending Subjects** (last 24h)
  - "cannot login" - 10 occurrences from 6 users
  - "payment failed" - 5 occurrences from 4 users

### Escalation Rule Configuration
Admins can configure:
- Occurrence count threshold
- Time window (hours)
- Priority to escalate to
- Enable/disable individual rules

### Ticket Modal Display
When admin opens a ticket that was trend-escalated:
```
Priority: [HIGH 📈 TREND]
          📊 Reason: Help topic reported 5 times in 24 hours (threshold: 5)
          
OR

Priority: [HIGH 📈 TREND + 🤖 AUTO]
          🔍 Matched: down, critical
          📊 Trend: Similar subject reported 3 times in 12 hours
```

## Technical Details

### Database Tables

**priority_escalation_rules**
```sql
id, rule_name, rule_type, occurrence_count, time_window_hours, 
escalate_to_priority, is_active
```

**issue_occurrences**
```sql
id, help_topic_id, subject_hash, subject_normalized, ticket_id, 
user_id, created_at
```

**tickets (new columns)**
```sql
escalated_by_trend BOOLEAN,
trend_reason TEXT
```

### Key Classes

**TrendingIssue Model**
- `recordOccurrence()` - Track each ticket
- `checkForEscalation()` - Check if should escalate
- `getTrendingHelpTopics()` - Get trending topics
- `getTrendingSubjects()` - Get trending subjects
- `normalizeSubject()` - Clean subject for matching

### Subject Normalization
```php
Input:  "Can't login!!!"
Output: "cant login"

Input:  "Payment   Failed  - ERROR"
Output: "payment failed error"
```

This ensures variations like:
- "can't login" vs "cannot login" vs "cant login"
- "payment failed" vs "Payment Failed!!!"

...are treated as the same pattern.

## Benefits

✅ **Early Warning System** - Detect widespread issues immediately
✅ **Automatic Triage** - Critical mass = higher priority
✅ **Data-Driven** - Based on actual occurrence patterns
✅ **Prevents Overwhelm** - Escalate before too many tickets pile up
✅ **Different User Tracking** - Ignores spam from same user
✅ **Configurable** - Admins control thresholds
✅ **Transparent** - Shows why ticket was escalated

## Use Cases

1. **System Outage** - Multiple users report "cannot access" → Auto-escalate to URGENT
2. **Payment Gateway Issue** - 5+ users report payment failures → Auto-escalate to HIGH
3. **Feature Bug** - Several users report same problem → Alert admins
4. **Seasonal Spike** - Application deadline → More "application" help topics → Escalate

## Configuration Guide

### Adjust Thresholds
1. Go to **Admin → Settings → Escalation Rules** (future feature)
2. Edit existing rules or create new ones
3. Set:
   - Count (how many users?)
   - Time window (in how many hours?)
   - Priority to escalate to
4. Save

### View Trending Issues
1. Go to **Admin → Dashboard**
2. See "Trending Issues" widget
3. Shows:
   - Top help topics by user count
   - Top subject patterns
   - Recent escalations

## Future Enhancements

- [ ] Email alerts when trend threshold reached
- [ ] Auto-merge trending tickets
- [ ] Trend analytics dashboard
- [ ] Historical trend reports
- [ ] AI-powered subject similarity (beyond exact hash match)
- [ ] Auto-assignment of trending issues to specific agents
