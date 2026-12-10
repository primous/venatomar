@php
    $comp = $complementary ?? [];
    $compEnabled = ! empty($comp['enabled']);
    $issuer = $comp['issuer'] ?? [];
    $thirdParty = (! empty($comp['third_party_verified']) && ! empty($comp['third_party'])) ? $comp['third_party'] : [];
    $isCompact = ! empty($compact);
@endphp

@if ($compEnabled)
    <div style="background: #f8fafc; border: 1px solid #cbd5e1; border-left: 3px solid #0E7C66; padding: {{ $isCompact ? '1.1mm 1.8mm' : '1.5mm 2.2mm' }}; margin-bottom: {{ $isCompact ? '1.4mm' : '2mm' }}; font-size: {{ $isCompact ? '6.4pt' : '6.9pt' }}; color: #1f2937; line-height: 1.28;">
        <div style="font-weight: bold; color: #0E7C66; text-transform: uppercase; letter-spacing: 0.3px; margin-bottom: 0.8mm; font-size: {{ $isCompact ? '6.6pt' : '7.1pt' }};">
            {{ $t('complementary.title') }}
        </div>
        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: {{ ! empty($thirdParty) ? '48%' : '100%' }}; vertical-align: top; {{ ! empty($thirdParty) ? 'padding-right: 2mm; border-right: 0.5px solid #e2e8f0;' : '' }}">
                    <div style="font-weight: bold; color: #111827; margin-bottom: 0.4mm;">{{ $t('complementary.issuer_heading') }}</div>
                    <div>
                        <strong>{{ $t('complementary.issuer_identity') }} :</strong>
                        {{ $issuer['company_name'] ?? 'Venatomar' }}
                        @if (! empty($issuer['tax_id'])) · CIF {{ $issuer['tax_id'] }} @endif
                        @if (! empty($issuer['intermediary_number'])) · Reg. {{ $issuer['intermediary_number'] }} @endif
                    </div>
                    @php
                        $roleText = ! empty($issuer['role']) ? $issuer['role'] : $t('complementary.default_role');
                        $scopeText = ! empty($issuer['coverage_scope']) ? $issuer['coverage_scope'] : $t('complementary.default_scope');
                    @endphp
                    @if (! empty($roleText))
                        <div><strong>{{ $t('complementary.issuer_role_label') }} :</strong> {{ $roleText }}</div>
                    @endif
                    @if (! empty($scopeText))
                        <div><strong>{{ $t('complementary.coverage_scope_label') }} :</strong> {{ $scopeText }}</div>
                    @endif
                </td>
                @if (! empty($thirdParty))
                    <td style="width: 52%; vertical-align: top; padding-left: 2mm;">
                        <div style="font-weight: bold; color: #111827; margin-bottom: 0.4mm;">{{ $t('complementary.insurer_heading') }}</div>
                        @if (! empty($thirdParty['brand_name']))
                            <div><strong>{{ $t('complementary.insurer_brand') }} :</strong> {{ $thirdParty['brand_name'] }}</div>
                        @endif
                        @if (! empty($thirdParty['legal_entity']))
                            <div><strong>{{ $t('complementary.insurer_entity') }} :</strong> {{ $thirdParty['legal_entity'] }}</div>
                        @endif
                        @if (! empty($thirdParty['registration_key']))
                            <div><strong>{{ $t('complementary.insurer_reg') }} :</strong> {{ $thirdParty['registration_key'] }}</div>
                        @endif
                        @if (! empty($thirdParty['collective_policy_number']))
                            <div><strong>{{ $t('complementary.insurer_policy') }} :</strong> {{ $thirdParty['collective_policy_number'] }}</div>
                        @endif
                    </td>
                @endif
            </tr>
        </table>
        @if (! empty($comp['disclaimer_enabled']) && ! empty($thirdParty))
            <div style="margin-top: 0.8mm; padding-top: 0.7mm; border-top: 0.5px solid #e2e8f0; font-size: {{ $isCompact ? '6pt' : '6.4pt' }}; color: #475569; font-style: italic;">
                {{ $t('complementary.disclaimer') }}
            </div>
        @endif
    </div>
@endif
