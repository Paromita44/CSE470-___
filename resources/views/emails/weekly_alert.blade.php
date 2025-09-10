@component('mail::message')
# Weekly Safety Alert

@isset($recipientName)
Hello {{ $recipientName }},
@else
Hello,
@endisset

Here’s your safety summary for **{{ $weekRangeText }}**. These areas showed higher incident frequency in the past week:

@forelse ($areas as $row)
- **{{ $row->location }}** — {{ $row->incident_count }} incident(s)
@empty
Great news! No high-risk areas were flagged this week.
@endforelse

**Safety Tips**
- Stay alert in unfamiliar places.
- Share your route with a trusted contact.
- Use the Panic Button or Report Incident if you feel unsafe.

@component('mail::button', ['url' => config('app.url')])
Open Safety Platform
@endcomponent

Stay safe,  
{{ config('app.name') }}
@endcomponent