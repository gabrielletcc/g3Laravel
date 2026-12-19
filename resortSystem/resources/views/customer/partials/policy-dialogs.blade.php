{{--
    Policy pop-ups, opened by any link with data-policy="booking-terms|cancellation|privacy"
    (see js/customer/policies.js). The wording below is DRAFT copy written to fit the
    booking flow; have the resort review it before going live.
    $agreeField: name of the checkbox the "I agree" button ticks (optional).
--}}
@php($agreeField = $agreeField ?? null)

<dialog class="cl-dialog" id="policy-booking-terms" aria-labelledby="policy-booking-terms-title">
    <div class="cl-dialog-inner">
        <header class="cl-dialog-head">
            <div>
                <p class="cl-eyebrow">Casa de Luna</p>
                <h2 class="cl-dialog-title" id="policy-booking-terms-title">Booking Terms</h2>
            </div>
            <button type="button" class="cl-dialog-close" data-dialog-close aria-label="Close">&times;</button>
        </header>

        <div class="cl-dialog-body">
            <h3>Reservations</h3>
            <ul>
                <li>Your reservation is received once you confirm, and stays <strong>pending</strong> until payment is verified.</li>
                <li>We'll send your confirmation to the email address you give at checkout, so please make sure it is correct.</li>
                <li>The guest who books must be at least 18 years old and present at check-in with a valid ID.</li>
            </ul>

            <h3>Rates &amp; payment</h3>
            <ul>
                <li>Prices are in Philippine pesos (&#8369;) per villa per night. Packages are priced per stay; experiences are priced per guest, session, couple or tray as shown.</li>
                <li>Taxes and service fees are added at checkout.</li>
                <li>We accept credit/debit card (VISA, Mastercard), GCash, Maya and bank transfer.</li>
                <li>Bank transfer reservations are held for <strong>48 hours</strong>. If we haven't received payment by then, the reservation is released.</li>
            </ul>

            <h3>Your stay</h3>
            <ul>
                <li>Check-in is from <strong>2:00 PM</strong>; check-out is until <strong>12:00 noon</strong>. Early check-in and late check-out depend on availability.</li>
                <li>Each villa has a maximum number of guests, which includes children. Extra guests can't be accommodated.</li>
                <li>All villas are non-smoking. Pets are not allowed, except service animals.</li>
                <li>Quiet hours are from 10:00 PM to 7:00 AM.</li>
                <li>Guests are responsible for any damage to the villa or its contents during their stay.</li>
            </ul>

            <h3>Experiences &amp; packages</h3>
            <ul>
                <li>Experiences are scheduled with our concierge after you book and depend on weather and availability.</li>
                <li>If we have to cancel an experience, we'll offer another date or refund that experience in full.</li>
            </ul>

            <p class="cl-dialog-note">Changes to dates, guests or add-ons are made by our team. Email <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a> or call <a href="tel:+639175552862">+63 917 555 2862</a>.</p>
        </div>

        <footer class="cl-dialog-foot">
            <button type="button" class="cl-btn cl-btn--outline cl-btn--sm" data-dialog-close>Close</button>
            @if ($agreeField)
                <button type="button" class="cl-btn cl-btn--ink cl-btn--sm" data-dialog-agree="{{ $agreeField }}">I agree</button>
            @endif
        </footer>
    </div>
</dialog>

<dialog class="cl-dialog" id="policy-cancellation" aria-labelledby="policy-cancellation-title">
    <div class="cl-dialog-inner">
        <header class="cl-dialog-head">
            <div>
                <p class="cl-eyebrow">Casa de Luna</p>
                <h2 class="cl-dialog-title" id="policy-cancellation-title">Cancellation Policy</h2>
            </div>
            <button type="button" class="cl-dialog-close" data-dialog-close aria-label="Close">&times;</button>
        </header>

        <div class="cl-dialog-body">
            <p>How much we refund depends on how long before check-in (2:00 PM, Philippine time) you cancel.</p>

            <table class="cl-dialog-table">
                <thead>
                    <tr>
                        <th scope="col">When you cancel</th>
                        <th scope="col">Refund</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>14 days or more before check-in</td>
                        <td><strong>Full refund</strong></td>
                    </tr>
                    <tr>
                        <td>7 to 13 days before check-in</td>
                        <td>50% of the total</td>
                    </tr>
                    <tr>
                        <td>Less than 7 days before, or no-show</td>
                        <td>No refund</td>
                    </tr>
                </tbody>
            </table>

            <h3>Good to know</h3>
            <ul>
                <li>Packages and experiences follow the same timeline as your villa.</li>
                <li>Leaving early doesn't give a refund for the unused nights.</li>
                <li>You can move your dates once, at no charge, if you ask at least 7 days before check-in and the new dates are within 6 months. Any difference in rate applies.</li>
                <li>Refunds go back to the original payment method within 7 to 14 banking days.</li>
                <li>If a typhoon signal or a government travel restriction stops you from reaching the resort, you can move your dates or get a full refund.</li>
            </ul>

            <p class="cl-dialog-note">To cancel or change a reservation, email <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a> with your reservation ID (it starts with CDL-).</p>
        </div>

        <footer class="cl-dialog-foot">
            <button type="button" class="cl-btn cl-btn--outline cl-btn--sm" data-dialog-close>Close</button>
            @if ($agreeField)
                <button type="button" class="cl-btn cl-btn--ink cl-btn--sm" data-dialog-agree="{{ $agreeField }}">I agree</button>
            @endif
        </footer>
    </div>
</dialog>

<dialog class="cl-dialog" id="policy-privacy" aria-labelledby="policy-privacy-title">
    <div class="cl-dialog-inner">
        <header class="cl-dialog-head">
            <div>
                <p class="cl-eyebrow">Casa de Luna</p>
                <h2 class="cl-dialog-title" id="policy-privacy-title">Privacy Policy</h2>
            </div>
            <button type="button" class="cl-dialog-close" data-dialog-close aria-label="Close">&times;</button>
        </header>

        <div class="cl-dialog-body">
            <h3>What we collect</h3>
            <p>Your name, email address, mobile number, username, your bookings, and any special requests you share with us.</p>

            <h3>Why we collect it</h3>
            <ul>
                <li>To confirm and manage your reservations and send you updates about them.</li>
                <li>To prepare your villa and experiences, including celebrations or dietary needs.</li>
                <li>To fill in your details the next time you book.</li>
            </ul>

            <h3>How we look after it</h3>
            <ul>
                <li>We don't sell your information. We only share what's needed with the payment provider you choose.</li>
                <li>Passwords are stored encrypted, and only authorised staff can see your booking details.</li>
                <li>We handle your data in line with the Philippine Data Privacy Act of 2012 (Republic Act No. 10173).</li>
            </ul>

            <h3>Your choices</h3>
            <p>You can ask to see, correct or delete your information at any time by emailing <a href="mailto:stay@casadelunaresort.ph">stay@casadelunaresort.ph</a>.</p>
        </div>

        <footer class="cl-dialog-foot">
            <button type="button" class="cl-btn cl-btn--outline cl-btn--sm" data-dialog-close>Close</button>
            @if ($agreeField)
                <button type="button" class="cl-btn cl-btn--ink cl-btn--sm" data-dialog-agree="{{ $agreeField }}">I agree</button>
            @endif
        </footer>
    </div>
</dialog>
