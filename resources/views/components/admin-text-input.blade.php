@props([
    'id',
    'name',
    'value'       => '',
    'placeholder' => '',
    'label'       => '',
    'description' => '',
])

<tr class="form-field">
    <th scope="row">
        <label for="{{ $id }}">{{ $label }}</label>
        @if ($description)
            <p class="description">{{ $description }}</p>
        @endif
    </th>
    <td>
        <input
            id="{{ $id }}"
            type="text"
            class="regular-text"
            name="{{ $name }}"
            value="{{ esc_attr($value) }}"
            placeholder="{{ $placeholder }}"
        >
    </td>
</tr>
