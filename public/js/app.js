$(function () {
    function showMessage(text, type) {
        $('#result').addClass('d-none');
        $('#message').attr('class', 'alert alert-' + type).text(text);
    }

    function showHolidays(data) {
        let summary = data.count + ' holidays in ' + data.year + ', ' + data.onWeekend + ' on a weekend.';
        if (data.next) {
            summary += ' Next: ' + data.next.name + ' (' + data.next.date + ').';
        }
        $('#summary').text(summary);

        // .text() and not .html(): data from another server is never trusted as HTML
        const rows = data.holidays.map(function (h) {
            const $name = $('<td>').append($('<div>').text(h.name));
            if (h.localName !== h.name) {
                $name.append($('<div class="small text-secondary">').text(h.localName));
            }
            if (h.regions.length > 0) {
                $name.append($('<span class="badge text-bg-secondary text-wrap text-start">').text(h.regions.join(', ')));
            }
            return $('<tr>')
                .toggleClass('table-warning', h.weekend)
                .append($('<td class="text-nowrap">').text(h.date), $('<td>').text(h.weekday), $name);
        });

        $('#rows').empty().append(rows);
        $('#message').addClass('d-none');
        $('#result').removeClass('d-none');
    }

    function load() {
        showMessage('Loading...', 'info');
        $.ajax({
            url: 'api/holidays.php', // relative URL: works locally and live
            data: { country: $('#country').val(), year: $('#year').val() },
            dataType: 'json'
        }).done(showHolidays).fail(function (xhr) {
            const error = xhr.responseJSON && xhr.responseJSON.error;
            showMessage(error || 'Something went wrong. Please try again.', 'danger');
        });
    }

    $('#search').on('submit', function (event) {
        event.preventDefault();
        load();
    });

    // which commit is live
    $.getJSON('api/health.php').done(function (data) {
        $('#version').text(data.commit);
    });

    $('#year').val(new Date().getFullYear());
    load();
});
