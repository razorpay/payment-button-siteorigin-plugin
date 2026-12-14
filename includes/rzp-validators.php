<?php

/**
 * Validators shared by the admin render paths and the action handler.
 *
 * Razorpay API responses are third-party data and are treated as untrusted.
 * Escaping happens at the point of output; these helpers add structural
 * validation so a malformed identifier never reaches the API client or an
 * HTML attribute in the first place.
 */

/**
 * A payment-page / payment-button identifier: a short lowercase prefix
 * followed by an underscore and an opaque suffix (e.g. pl_MrCh4ntId).
 *
 * The suffix is deliberately permissive: Razorpay does not publish the exact
 * identifier grammar, and rejecting a legitimate id on a payments path is a
 * worse failure than accepting an odd one. What is enforced is only the
 * property that matters here — no quotes, angle brackets, ampersands or
 * whitespace, so the value cannot terminate an HTML attribute or a URL path.
 * Output escaping remains the primary defence; this is depth.
 *
 * @param mixed $id
 * @return bool
 */
function rzp_is_valid_button_id($id)
{
    if (!is_string($id) || $id === '')
    {
        return false;
    }

    return (bool) preg_match('/^[a-z][a-z0-9]{1,15}_[A-Za-z0-9_-]{1,64}$/', $id);
}
