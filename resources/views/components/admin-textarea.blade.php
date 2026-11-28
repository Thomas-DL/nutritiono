@props([
    'id',
    'name',
    'value'       => '',
    'placeholder' => '',
    'label'       => '',
    'description' => '',
    'rows'        => 4,
])

<tr class="form-field">
    <th scope="row">
        <label for="{{ $id }}">{{ $label }}</label>
        @if ($description)
            <p class="description">{{ $description }}</p>
        @endif
    </th>
    <td>
        <textarea
            id="{{ $id }}"
            name="{{ $name }}"
            placeholder="{{ $placeholder }}"
            rows="{{ $rows }}"
            class="large-text"
        >{!! esc_textarea($value) !!}</textarea>
    </td>
</tr>
