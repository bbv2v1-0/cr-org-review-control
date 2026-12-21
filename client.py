from quota_service import fetch_quota


def quota_for(account_id):
    """Return the quota limit for an account."""
    return fetch_quota(account_id)["limit"]
