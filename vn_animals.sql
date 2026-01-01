-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th1 02, 2026 lúc 12:03 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `vn_animals`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `animals`
--

CREATE TABLE `animals` (
  `id` int(11) NOT NULL,
  `name_vi` varchar(255) DEFAULT NULL,
  `scientific_name` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `features` text DEFAULT NULL,
  `distribution` text DEFAULT NULL,
  `conservation_status` text DEFAULT NULL,
  `image_url` text DEFAULT NULL,
  `CategorID` int(11) DEFAULT NULL,
  `TagID` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `animals`
--

INSERT INTO `animals` (`id`, `name_vi`, `scientific_name`, `description`, `features`, `distribution`, `conservation_status`, `image_url`, `CategorID`, `TagID`) VALUES
(1, 'Cá Lóc', 'Channa striata', 'Là loài cá săn mồi nước ngọt thuộc họ Cá quả (Channidae). Có giá trị kinh tế và thực phẩm cao ở nhiều nước châu Á, đặc biệt là Đông Nam Á.', 'Thân hình trụ dài, đầu to, dẹt giống đầu rắn (nên có tên là Snakehead). Có vây lưng dài, vây hậu môn dài. Có cơ quan hô hấp phụ (bong bóng dài) cho phép cá thở không khí, giúp chúng sống sót khá lâu trên cạn hoặc trong môi trường nước thiếu oxy. Cá có thể dài tới 1m và nặng tới 3kg. Cá con thường được bố mẹ bảo vệ.', 'Phân bố rộng rãi tại châu Á nhiệt đới, bao gồm Việt Nam (phổ biến ở các ao hồ, sông suối, kênh rạch, ruộng lúa ở Đồng bằng sông Cửu Long và miền Bắc), Ấn Độ, Trung Quốc, Thái Lan, và các nước Đông Dương.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN), do là loài phân bố rộng, có khả năng thích nghi tốt và được nuôi trồng phổ biến.', 'https://thegioidongvat.co/wp-content/uploads/2018/06/ca-loc-2.png', 1, 1),
(2, 'Cá Rô Đồng', 'Anabas testudineus', 'Là loài cá nước ngọt phổ biến, thuộc họ Anabantidae. Được biết đến với khả năng đặc biệt là bò trên mặt đất, sống được ở môi trường bùn lầy, và khả năng sinh tồn cao trong điều kiện khắc nghiệt.', 'Thân ngắn, hơi dẹt, có màu nâu sẫm hoặc xám đen. Vảy lớn, thô ráp. Đặc điểm nổi bật nhất là có cơ quan hô hấp phụ (mê lộ) giúp cá lấy oxy trực tiếp từ không khí, cho phép chúng bò lên bờ để di chuyển sang khu vực nước khác (nên có tên là Climbing Perch).', 'Phân bố rộng rãi khắp châu Á nhiệt đới và cận nhiệt đới, bao gồm Việt Nam (phổ biến ở ao hồ, đồng ruộng, kênh rạch từ miền Bắc đến Đồng bằng sông Cửu Long), Ấn Độ, Sri Lanka, Thái Lan, Malaysia.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, có khả năng thích nghi cao và được khai thác cũng như nuôi trồng rộng rãi.', 'https://upload.wikimedia.org/wikipedia/commons/f/f0/Anabas_testudineus.png', 1, 1),
(3, 'Cá Chép', 'Cyprinus carpio', 'Là một trong những loài cá nước ngọt quan trọng nhất thế giới, được nuôi trồng rộng rãi vì giá trị thực phẩm và cũng là loài cá cảnh. Cá chép có vai trò văn hóa và lịch sử quan trọng ở nhiều nước, đặc biệt là ở châu Á.', 'Thân hình to, hơi dẹt bên, có miệng hướng xuống với hai cặp râu rõ rệt (râu mép và râu hàm). Vây lưng dài, có tia vây cứng lớn và răng cưa sắc bén. Màu sắc đa dạng tùy thuộc vào giống (vàng nhạt, vàng sẫm, xám, đen). Cá có thể sống tới 50 năm và đạt trọng lượng lớn.', 'Nguồn gốc ban đầu ở châu Á (từ Biển Đen đến Trung Quốc, Việt Nam) và châu Âu. Hiện nay, do được nuôi trồng và du nhập, cá chép phân bố rộng khắp thế giới. Ở Việt Nam, cá chép được tìm thấy ở hầu hết các ao hồ, sông suối và được nuôi phổ biến.', 'Vulnerable (VU) - Sắp Nguy Cấp (theo IUCN) đối với quần thể hoang dã tự nhiên. Tuy nhiên, các chủng được nuôi trồng và thả vào môi trường thì rất phổ biến và không bị đe dọa.', 'https://bizweb.dktcdn.net/100/308/217/files/ca-chep.jpg?v=1641199111385', 1, 1),
(4, 'Cá Diêu Hồng', 'Oreochromis spp', 'Là một loại cá rô phi có màu hồng hoặc đỏ, được lai tạo để tăng giá trị thẩm mỹ và thị trường. Đây là một loài nuôi trồng thủy sản quan trọng toàn cầu do tốc độ lớn nhanh và khả năng thích nghi cao.', 'Hình dáng giống cá rô phi, thân dẹp bên, vây lưng dài. Đặc điểm nổi bật là toàn thân có màu hồng tươi đến đỏ cam, thịt trắng, thơm ngon. Cá Diêu Hồng có khả năng chịu đựng tốt với môi trường nước lợ và nước ngọt.', 'Nguồn gốc lai tạo. Hiện nay phân bố và được nuôi trồng rộng rãi trên khắp thế giới, đặc biệt là các nước nhiệt đới và cận nhiệt đới. Ở Việt Nam, đây là loài cá nuôi phổ biến ở các ao hồ, bè, và lồng trên sông.', 'Không áp dụng tình trạng bảo tồn IUCN cho loài lai tạo. Các loài gốc (O. niloticus, O. mossambicus) thường được xếp vào mức Least Concern (LC) - Ít Quan Tâm do sự phổ biến toàn cầu.', 'https://tepbac.com/upload/news/ge_image/2023/03/ca-dieu-hong_1677903392.jpg', 1, 1),
(5, 'Cá Thát Lát', 'Chitala ornata', 'Là loài cá nước ngọt thuộc họ Notopteridae. Nổi tiếng với thịt dai, ngon, thường được dùng để làm chả cá. Cá thát lát cườm còn là loài cá cảnh có giá trị.', 'Thân cá dẹt bên, rất dài và thuôn, phần đuôi nhỏ dần. Đặc điểm nổi bật nhất là vây hậu môn và vây đuôi hợp thành một dải vây liên tục chạy dọc phần dưới của thân, tạo nên dáng bơi lượn sóng độc đáo. Thân có màu xám bạc, với nhiều vệt tròn đen (cườm) có viền trắng.', 'Chủ yếu phân bố ở các hệ thống sông lớn tại Đông Nam Á, bao gồm Việt Nam (Đồng bằng sông Cửu Long, các sông ở miền Trung), Thái Lan, Lào, và Campuchia.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN), do loài này phổ biến trong tự nhiên và được nuôi trồng rộng rãi để làm thực phẩm và cá cảnh.', 'https://muabanthuysan.vn/wp-content/uploads/2024/12/ca-thac-lac-7.jpg', 1, 1),
(6, 'Cá Thu', 'Scomberomorus guttatus', 'Là loài cá biển di cư thuộc họ Cá thu ngừ (Scombridae). Cá thu là nguồn thực phẩm giàu dinh dưỡng và là loài cá khai thác thương mại quan trọng bậc nhất ở các vùng biển nhiệt đới.', 'Thân hình thon dài, hình thoi, dẹp bên, rất rắn chắc, phù hợp với việc bơi nhanh. Da trơn, vảy nhỏ. Đặc điểm nhận dạng là các vây phụ nhỏ (finlets) chạy dọc theo lưng và bụng giữa vây lưng/hậu môn và vây đuôi. Màu sắc lưng xanh đậm hoặc xám, bụng trắng bạc.', 'Phân bố ở vùng biển nhiệt đới và cận nhiệt đới trên toàn thế giới. Ở Việt Nam, Cá thu rất phổ biến và được khai thác dọc theo bờ biển từ Bắc vào Nam, đặc biệt là Biển Đông và Tây Thái Bình Dương.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN) đối với nhiều loài phổ biến (như S. guttatus). Tuy nhiên, một số loài cá thu khác đang bị đánh giá lại do áp lực khai thác quá mức.', 'https://haisanlonghai.net/wp-content/uploads/2020/08/ca-thu-2.jpg', 1, 1),
(7, 'Cá Ngừ Đại Dương', 'Thunnus albacares', 'Là loài cá biển di cư lớn, thuộc họ Cá thu ngừ (Scombridae). Cá ngừ vây vàng là loài săn mồi đỉnh cao, có giá trị thương mại quốc tế rất lớn, là nguyên liệu chính cho món sashimi và đóng hộp.', 'Thân hình ngư lôi (fusiform), thon và rất khỏe. Đặc điểm nổi bật nhất là vây lưng thứ hai và vây hậu môn có màu vàng sáng và có thể kéo dài thành các dải vây mảnh (finlets) màu vàng chạy dọc sống lưng. Là một trong những loài cá nhanh nhất đại dương.', 'Phân bố rộng rãi trên các đại dương nhiệt đới và cận nhiệt đới trên toàn thế giới, bao gồm Biển Đông và Tây Thái Bình Dương. Ở Việt Nam, loài này được khai thác mạnh ở các vùng biển xa bờ.', 'Near Threatened (NT) - Sắp Bị Đe Dọa (theo IUCN). Tình trạng này do áp lực đánh bắt quá mức trên toàn cầu, mặc dù quần thể vẫn còn tương đối lớn.', 'https://production-cdn.pharmacity.io/digital/original/plain/blog/d627c024c3ae804a6ef0e33c749b9e141747030326-scaled-1.jpg?X-Amz-Content-Sha256=UNSIGNED-PAYLOAD&X-Amz-Algorithm=AWS4-HMAC-SHA256&X-Amz-Credential=AKIAUYXZVMJM5QUYWSVO%2F20250612%2Fap-southeast-1%2Fs3%2Faws4_request&X-Amz-Date=20250612T074004Z&X-Amz-SignedHeaders=host&X-Amz-Expires=600&X-Amz-Signature=36d4e119c3125d65dc0bf0bf4417651cf0215e2817a45399148e30fb01c0a65f', 1, 1),
(8, 'Cá Kiếm', 'Xiphias gladius', 'Là loài cá săn mồi di cư ở đại dương, thuộc họ Xiphiidae. Chúng nổi tiếng với tốc độ bơi nhanh và cái \"kiếm\" dài, phẳng, sắc bén nhô ra từ hàm trên. Cá kiếm là loài cá thương mại có giá trị cao.', 'Thân hình trụ, tròn, thuôn dài. Đặc điểm nổi bật nhất là cái kiếm (mỏ) dài, phẳng, chiếm khoảng 1/3 tổng chiều dài cơ thể, dùng để tấn công và làm choáng con mồi. Cá trưởng thành không có răng và vảy. Chúng là loài máu nóng cục bộ (có khả năng giữ nhiệt ở mắt và não), giúp chúng hoạt động tốt ở vùng nước sâu và lạnh.', 'Phân bố ở tất cả các đại dương nhiệt đới và ôn đới trên toàn thế giới, bao gồm Biển Đông. Chúng thường sống ở vùng nước sâu, xa bờ.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Mặc dù từng bị đánh bắt quá mức trong quá khứ, các biện pháp quản lý đã giúp quần thể phục hồi ở nhiều khu vực, duy trì ở mức ổn định.', 'https://vcdn1-dulich.vnecdn.net/2017/07/30/Untitled1-1501383942.jpg?w=500&h=300&q=100&dpr=1&fit=crop&s=AZ9Lqb2uDHO-5jRjyckNXA', 1, 1),
(9, 'Cá Đối', 'Mugil cephalus', 'Là loài cá thuộc họ Mugilidae, sống chủ yếu ở vùng nước lợ và ven biển, thường di chuyển giữa vùng nước ngọt (cửa sông) và nước mặn (biển). Cá đối có giá trị thực phẩm và được khai thác/nuôi trồng phổ biến.', 'Thân hình trụ, thon dài, hơi dẹp bên. Đầu dẹt, mắt lớn, miệng nhỏ. Đặc trưng bởi hai vây lưng tách biệt rõ ràng, vây đuôi chia thùy sâu. Cá đối thường có màu xám bạc ở lưng và trắng bạc ở bụng, có các vạch sẫm màu chạy dọc theo thân.', 'Phân bố rộng rãi ở các vùng biển nhiệt đới và cận nhiệt đới trên toàn thế giới, bao gồm các vùng ven biển và cửa sông của Việt Nam (từ Bắc vào Nam).', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài cá có khả năng thích nghi tốt, phân bố rộng và số lượng lớn.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTNk6pcWV5EWzJoQqQoHXtvW2rbYPQe5DEe_Q&s', 1, 1),
(10, 'Cóc Nhà', 'Duttaphrynus melanostictus', 'Là một loài lưỡng cư thuộc họ Cóc (Bufonidae), rất phổ biến ở các khu vực đô thị, nông thôn và rừng thưa ở châu Á. Chúng đóng vai trò quan trọng trong việc kiểm soát côn trùng và sâu bọ gây hại.', 'Kích thước trung bình đến lớn, da sần sùi với nhiều mụn cóc (glands). Đặc điểm nổi bật nhất là tuyến mang tai (parotoid glands) lớn nằm sau mắt, tiết ra chất độc màu trắng sữa (bufotoxin) để tự vệ. Thường có màu nâu, xám hoặc đen, với các đốm đen rải rác.', 'Phân bố rộng rãi tại Nam Á và Đông Nam Á, bao gồm Việt Nam (xuất hiện ở khắp các tỉnh thành, từ đồng bằng đến miền núi). Chúng sống gần người, trong vườn, ruộng, và các khu vực ẩm ướt.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài cực kỳ phổ biến, có khả năng thích nghi cao và số lượng lớn.', 'https://yhoccotruyen.com.vn/wp-content/uploads/2016/01/coc-nha.jpg', 2, 1),
(11, 'Ếch Đồng', 'Hoplobatrachus rugulosus', 'Là loài lưỡng cư lớn, thuộc họ Dicroglossidae. Ếch đồng là loài phổ biến và quan trọng trong ẩm thực và nuôi trồng ở nhiều nước Đông Nam Á.', 'Thân hình to, cơ bắp, da có nhiều nếp nhăn (gờ da) dọc lưng. Màu sắc thường là xanh ô liu hoặc nâu xám, với các đốm đen không đều. Chân sau rất khỏe, thích nghi với việc nhảy xa và bơi lội. Chúng có thể dài tới 12 cm.', 'Phân bố rộng rãi tại Đông Á và Đông Nam Á, bao gồm Việt Nam (rất phổ biến ở các vùng đồng bằng, ruộng lúa, ao hồ, và kênh rạch), Trung Quốc, Thái Lan, Malaysia, và Lào.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, được nuôi trồng rộng rãi, và quần thể hoang dã tương đối ổn định.', 'https://tepbac.com/upload/species/ge_image/images.jpg', 2, 1),
(12, 'Chẫu Chuộc', 'Polypedates leucomystax', 'Là loài ếch cây cỡ vừa, có khả năng sống cả trên cây cối và dưới mặt đất gần nước. Chúng nổi tiếng với tiếng kêu to vang vọng và là một loài tiêu biểu trong hệ sinh thái nông nghiệp.', 'Thân hình mảnh dẻ, chân dài. Đặc điểm nổi bật là các đĩa bám (suckers) lớn ở đầu ngón tay và ngón chân giúp chúng bám vào bề mặt thẳng đứng. Màu sắc cơ thể thay đổi từ nâu nhạt đến nâu vàng, thường có bốn sọc sẫm màu chạy dọc theo lưng.', 'Phân bố rộng rãi tại Đông Á và Đông Nam Á, bao gồm Việt Nam (phổ biến ở các khu vực có cây xanh, bụi rậm, và ruộng lúa từ đồng bằng đến miền núi).', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, thích nghi tốt với môi trường sống bị con người thay đổi.', 'https://nhabup.vn/uploads/news/2025_02/chaochuoc.jpg', 2, 1),
(13, 'Nhái Bầu', 'Microhyla fissipes', 'Là loài lưỡng cư nhỏ thuộc họ Nhái bầu (Microhylidae). Chúng nổi tiếng với tiếng kêu \"bầu bầu\" đặc trưng và thường sống ẩn mình trong cỏ hoặc dưới đất ẩm ướt.', 'Kích thước rất nhỏ, thân hình tròn trịa, đầu nhỏ và mõm nhọn. Da trơn hoặc hơi nhăn. Đặc điểm đáng chú ý là có một đường sẫm màu hình đồng hồ cát hoặc hoa văn phức tạp ở lưng. Chúng có bàn chân sau dài, dùng để đào bới.', 'Phân bố rộng rãi tại Đông Á và Đông Nam Á, bao gồm Việt Nam (cực kỳ phổ biến ở các vùng đồng bằng, ruộng lúa, và các khu vực có bùn lầy), Trung Quốc, Thái Lan.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài có số lượng lớn, khả năng thích nghi cao và phân bố rộng.', 'https://daklak.gov.vn/documents/10181/2107421/nh%C3%A1i+b%E1%BA%A7u+daklak.jpg', 2, 1),
(14, 'Ễnh Ương', 'Kaloula pulchra', 'Là loài lưỡng cư thuộc họ Microhylidae. Ễnh ương nổi bật nhờ kích thước lớn so với các loài nhái bầu khác và các sọc màu đặc trưng. Chúng thường được tìm thấy ở những nơi có bùn lầy hoặc sau những cơn mưa lớn.', 'Thân hình tròn mập, gần như hình quả bầu. Da trơn láng, màu nâu xám hoặc đen. Đặc điểm dễ nhận biết nhất là hai sọc lớn màu vàng hoặc cam nhạt chạy dọc hai bên cơ thể. Khi bị đe dọa, chúng phồng người lên để trông to hơn.', 'Phân bố rộng rãi tại Đông Á và Đông Nam Á, bao gồm Việt Nam (phổ biến ở các vùng đồng bằng, ruộng lúa, và rừng thưa), Trung Quốc, Thái Lan, Malaysia, và Indonesia.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, có khả năng thích nghi cao và số lượng ổn định.', 'https://cdnnews.mogi.vn/news/wp-content/uploads/2022/10/25121938/enh-uong-vao-nha-la-diem-gi-2.jpg', 2, 1),
(15, 'Ếch Suối', 'Amolops chunganensis', 'Là loài ếch sống bán thủy sinh, chuyên cư trú trong và xung quanh các suối đá, thác nước sạch ở vùng núi. Chúng là loài chỉ thị cho chất lượng nước trong lành.', 'Thân hình mảnh dẻ, đầu dẹt, da trơn láng. Đặc điểm nổi bật là các đĩa bám (suckers) ở đầu ngón chân và ngón tay rất phát triển, giúp chúng bám chắc vào các tảng đá trơn ướt trong dòng nước chảy xiết. Thường có màu xanh rêu hoặc nâu với các đốm đen, bụng màu trắng.', 'Phân bố ở Đông Nam Á và Nam Trung Quốc, bao gồm Việt Nam (chủ yếu ở các khu vực rừng núi có suối và thác nước trong lành ở miền Bắc và miền Trung), Trung Quốc.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN), do loài này phân bố rộng. Tuy nhiên, chúng dễ bị tổn thương bởi ô nhiễm nguồn nước và mất môi trường sống.', 'https://upload.wikimedia.org/wikipedia/commons/b/b0/Rana_nigrovittata.jpg', 2, 1),
(16, 'Rắn Mối', 'Eutropis multifasciata', 'Là loài thằn lằn thuộc họ Scincidae. Chúng hoạt động ban ngày, thường thấy bò trên mặt đất, trong các bụi cỏ hoặc quanh nhà dân. Rắn mối là loài có giá trị thực phẩm và chăn nuôi ở một số địa phương.', 'Thân hình trụ, thon dài, có bốn chân nhỏ nhưng khỏe, và một cái đuôi dài, dễ đứt để thoát thân khi bị tấn công. Da có vảy trơn láng, óng ánh. Màu sắc lưng thường là nâu hoặc nâu xám, bụng màu vàng nhạt. Đặc điểm nổi bật là sọc màu vàng hoặc cam nhạt chạy dọc hai bên hông.', 'Phân bố rộng rãi tại Nam Á và Đông Nam Á, bao gồm Việt Nam (cực kỳ phổ biến ở khắp các vùng đồng bằng, vườn cây, và khu vực nông thôn), Ấn Độ, Trung Quốc, Indonesia.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, có khả năng thích nghi cao và số lượng lớn.', 'https://pestkill247.com/wp-content/uploads/2024/08/z5774280005507_74d26cc242e0fdea0b9e78b0cd197efb.jpg', 3, 1),
(17, 'Thạch Sùng', 'Hemidactylus frenatus', 'Là loài thằn lằn bóng nhỏ bé, sống cộng sinh với con người. Chúng hoạt động về đêm, săn bắt côn trùng và là loài bò sát phổ biến nhất trong các khu dân cư.', 'Thân hình mảnh dẻ, đầu dẹt, da có màu trắng đục, xám hoặc nâu nhạt. Đặc điểm nổi bật là các đĩa bám (lamellae) rất phát triển dưới ngón chân, cho phép chúng leo trèo trên tường, trần nhà và các bề mặt trơn nhẵn một cách dễ dàng.', 'Phân bố rộng rãi tại châu Á nhiệt đới và đã được du nhập khắp thế giới. Ở Việt Nam, chúng có mặt ở khắp mọi nơi, từ nhà ở, công trình xây dựng đến cây cối xung quanh khu dân cư.', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài cực kỳ phổ biến và thích nghi tốt.', 'https://suckhoedoisong.qltns.mediacdn.vn/zoom/600_315/Images/duylinh/2018/12/24/thach-sung-giup-chua-nhieu-benh1545588393.jpg', 3, 1),
(18, 'Rùa biển', 'Chelonia mydas', 'Là loài bò sát biển di cư lớn, thuộc họ Cheloniidae. Chúng đóng vai trò quan trọng trong hệ sinh thái biển, đặc biệt là duy trì các thảm cỏ biển. Rùa Xanh là loài đang bị đe dọa nghiêm trọng.', 'Cơ thể dẹp, thích nghi với môi trường nước. Có mai hình bầu dục, màu nâu sẫm hoặc xanh ô liu. Đặc điểm nổi bật là một cặp vảy trước trán và hàm răng cưa, thích nghi với chế độ ăn chủ yếu là thực vật biển (thảo ăn) khi trưởng thành.', 'Phân bố ở các vùng biển nhiệt đới và cận nhiệt đới trên toàn thế giới. Ở Việt Nam, Rùa Xanh làm tổ và sinh sản chủ yếu tại Côn Đảo, và một số bãi biển ở miền Trung.', 'Endangered (EN) - Nguy Cấp (theo IUCN). Số lượng quần thể toàn cầu đã suy giảm nghiêm trọng do săn bắt, mất môi trường làm tổ, và ô nhiễm biển.', 'https://gcs.tripi.vn/public-tripi/tripi-feed/img/473876MHN/thong-tin-huu-ich-can-biet-ve-loai-rua-bien-883123.jpg', 3, 1),
(19, 'Ba Ba', 'Pelodiscus sinensis', 'Là loài rùa nước ngọt cỡ lớn thuộc họ Ba Ba (Trionychidae). Chúng nổi tiếng với mai mềm, da trơn và được nuôi trồng rộng rãi để làm thực phẩm.', 'Mai (vỏ) dẹt, hình bầu dục, không có lớp vảy cứng mà được bao phủ bởi lớp da mềm. Cổ dài, có thể duỗi ra rất nhanh để đớp mồi. Chân có màng bơi. Chúng sống chủ yếu dưới đáy bùn và có thể ở dưới nước trong thời gian dài.', 'Nguồn gốc ở Đông Á (Trung Quốc, Đài Loan, Nhật Bản) và Đông Nam Á. Ở Việt Nam, Ba Ba Trơn được nuôi trồng rộng rãi ở các ao hồ, sông ngòi từ Bắc vào Nam, và cũng có quần thể hoang dã.', 'Vulnerable (VU) - Sắp Nguy Cấp (theo IUCN) đối với quần thể hoang dã. Số lượng tự nhiên suy giảm do mất môi trường sống và khai thác quá mức, nhưng số lượng nuôi trồng rất lớn.', 'https://tainangviet.vn/source/image/KHCN/dac-diem-sinh-hoc-cua-baba.jpg', 3, 1),
(20, 'Cá Sấu Nước Ngọt', 'Crocodylus siamensis', 'Là loài cá sấu cỡ trung bình, chủ yếu sống ở môi trường nước ngọt. Loài này từng phổ biến ở Việt Nam nhưng đã bị săn bắt gần như tuyệt chủng trong tự nhiên. Hiện nay, chúng được nuôi trồng rộng rãi.', 'Thân hình to lớn, da có nhiều lớp vảy cứng. Đặc điểm nổi bật là mõm tương đối rộng và ngắn so với các loài cá sấu khác. Màu da thường là xanh ô liu hoặc nâu nhạt. Mặc dù là loài nước ngọt, chúng cũng có thể chịu được nước lợ nhẹ.', 'Nguồn gốc ở Đông Nam Á (Thái Lan, Lào, Campuchia, Malaysia, và Việt Nam). Trong tự nhiên ở Việt Nam, chúng chỉ còn quần thể nhỏ được tái thả và bảo vệ nghiêm ngặt (ví dụ: Vườn quốc gia Cát Tiên).', 'Critically Endangered (CR) - Cực Kỳ Nguy Cấp (theo IUCN) đối với quần thể hoang dã. Loài này đã tuyệt chủng chức năng trong tự nhiên ở nhiều nơi, bao gồm Việt Nam, nhưng số lượng nuôi trồng thương mại rất lớn.', 'https://casauhoaca.com/images/2019/t10/ca-sau-crocodylus-siamensis.JPG', 3, 1),
(21, 'Rắn hổ mang', 'Naja kaouthia', 'Là loài rắn độc thuộc họ Rắn hổ (Elapidae). Rắn hổ mang nổi tiếng với khả năng bành mang rộng khi bị đe dọa và là một trong những loài rắn gây tử vong cao nhất ở Việt Nam.', 'Kích thước trung bình đến lớn, thân hình rắn chắc. Đặc điểm nổi bật nhất là khả năng bành rộng da ở cổ (tạo thành mũ) khi phòng thủ. Trên mặt sau của mũ, có một vòng tròn trắng lớn giống như một \"mắt kính\" (monocle). Rắn có nọc độc thần kinh và gây hoại tử mô mạnh.', 'Phân bố rộng rãi tại Nam Á và Đông Nam Á, bao gồm Việt Nam (xuất hiện khắp các vùng đồng bằng, đồi núi thấp, ruộng lúa và rừng thưa).', 'Least Concern (LC) - Ít Quan Tâm (theo IUCN). Đây là loài phổ biến, mặc dù bị đe dọa cục bộ do mất môi trường sống và khai thác.', 'https://changadongtao.com/wp-content/uploads/2022/06/ruou-ran-ho-mang34.jpg', 3, 1),
(22, 'Chim sẻ', 'Passer domesticus', 'Là loài chim nhỏ, mập mạp, thường được nhìn thấy ở môi trường đô thị và nông thôn. Chúng có mỏ ngắn, khỏe, thích nghi với việc ăn hạt. Tiếng kêu là những tiếng \"chíp chíp\" lớn.', 'Chim Trống: Chóp đầu xám, má trắng, yếm đen, lưng có vằn nâu đen. Chim Mái & Chim Non: Màu nâu nhạt, đồng nhất hơn, không có mảng đen trên đầu và ngực.', 'Gần như toàn cầu (Cosmopolitan). Ban đầu có nguồn gốc từ Trung Đông, nay đã được du nhập rộng rãi và sinh sống ở hầu hết các lục địa, trừ Nam Cực.', 'Ít quan tâm (Least Concern - LC) theo IUCN. Mặc dù có sự suy giảm ở một số khu vực châu Âu, nhưng tổng thể quần thể toàn cầu vẫn rất lớn và ổn định.', 'https://cdn.kienthuc.net.vn/images/b389f3f65beca4f3ecce520cd60dc14c02ee937995f999da0a41c8e303cac64acb882f4bbb4205ba2f6a3fe3e988b63ee4430fe7f9b1d3ffb90ca78158f00d0d5aeb4608a4a5381f8cf8b139ea894c097779737eab2d7ecf26320ab0b60bb5d1fba30d9a7d3640fce933b196e90e56bc/hoa-mat-voi-su-phong-phu-cua-cac-loai-chim-se-viet-nam-1.jpg', 4, 1),
(23, 'Bồ câu', 'Columba livia', 'Là loài chim cỡ trung bình, có thân hình tròn trịa, cổ ngắn, và đầu nhỏ. Chúng nổi tiếng với tiếng kêu \"cúc cù cu\" trầm và đều đặn.', 'Màu sắc rất đa dạng (trắng, đen, xám, nâu), đặc biệt là ở bồ câu nhà. Dạng hoang dã (Rock Dove) nguyên thủy thường có lông màu xám xanh, có hai vạch đen rõ rệt trên cánh.', 'Toàn cầu (Cosmopolitan), đặc biệt là ở các thành phố lớn và khu vực nông nghiệp. Nguồn gốc hoang dã là ở các vách đá ven biển Châu Âu, Bắc Phi, và Châu Á.', 'Ít quan tâm (Least Concern - LC) theo IUCN. Chúng là loài chim rất thành công trong việc thích nghi với môi trường sống do con người tạo ra, và quần thể rất lớn.', 'https://upload.wikimedia.org/wikipedia/commons/e/ee/Homing_pigeon.jpg', 4, 1),
(24, 'Chích chòe than', 'Copsychus saularis', 'Là loài chim hót cỡ trung bình, nổi bật với tiếng hót du dương, phức tạp và khả năng bắt chước tiếng chim khác. Chúng thường dùng đuôi dài để nhún nhảy khi tìm kiếm thức ăn.', 'Chim Trống: Lông màu đen bóng ở đầu, ngực, lưng và đuôi. Có một mảng trắng lớn trên cánh và bụng màu trắng. Chim Mái: Màu xám than thay vì đen bóng.', 'Rộng rãi ở Nam và Đông Nam Á, từ Pakistan, Ấn Độ, đến Philippines, bao gồm cả Việt Nam. Thường sống ở khu vườn, công viên và rừng cây bụi.', 'Ít quan tâm (Least Concern - LC) theo IUCN. Quần thể vẫn ổn định, mặc dù chúng thường bị săn bắt để nuôi làm chim cảnh do tiếng hót hay.', 'https://inoxthaian.vn/wp-content/uploads/2022/07/chich-choe-than-1.webp', 4, 1),
(25, 'Mèo Rừng Châu Á', 'Prionailurus bengalensis', 'Là loài mèo hoang dã cỡ nhỏ (kích thước tương đương hoặc lớn hơn mèo nhà một chút). Chúng là loài săn mồi hoạt động chủ yếu về đêm và nổi tiếng với khả năng leo trèo và bơi lội giỏi.', 'Bộ lông có nhiều đốm đen giống như báo (đây là lý do có tên gọi Mèo Báo). Lông có màu vàng nhạt ở phía Nam và nâu xám hơn ở phía Bắc. Mắt to, có các sọc đen trắng chạy dọc từ đỉnh đầu đến mũi.', 'Rộng khắp Nam Á, Đông Á và Đông Nam Á, bao gồm hầu hết các khu vực rừng núi trung du và miền núi ở Việt Nam. Chúng sống trong nhiều loại môi trường từ rừng mưa đến rừng cây bụi.', 'Ít quan tâm (Least Concern - LC) theo IUCN (Liên minh Bảo tồn Thiên nhiên Quốc tế) trên toàn cầu. Tuy nhiên, ở Việt Nam, chúng thuộc nhóm nguy cấp, quý hiếm (Nhóm IIB trong Sách Đỏ) và được pháp luật bảo vệ do bị đe dọa bởi nạn săn bắt và mất môi trường sống.', 'https://upload.wikimedia.org/wikipedia/commons/thumb/4/48/Felis_silvestris_ornata.jpg/330px-Felis_silvestris_ornata.jpg', 5, 1),
(26, 'Hổ Đông Dương', 'Panthera tigris corbetti', 'Là phân loài hổ có kích thước trung bình, nhỏ hơn Hổ Siberia và Hổ Bengal. Chúng là loài săn mồi đơn độc, hoạt động chủ yếu về đêm, đóng vai trò quan trọng trong việc giữ cân bằng hệ sinh thái rừng.', 'Bộ lông màu cam sẫm hoặc nâu đỏ với các sọc đen hẹp và ngắn hơn so với các phân loài khác. Con đực trưởng thành có thể nặng tới $150$–$195$ kg.', 'Từng phân bố rộng khắp các khu rừng và đồi núi ở Đông Dương (Việt Nam, Lào, Campuchia, Thái Lan và Myanmar). Hiện nay, quần thể còn lại rất ít, chủ yếu tập trung ở Thái Lan và Myanmar. Hổ Đông Dương được xem là đã tuyệt chủng chức năng ở Việt Nam (functional extinction).', 'Cực kỳ nguy cấp (Critically Endangered - CR) theo IUCN. Số lượng cá thể trưởng thành trong tự nhiên được ước tính còn chưa đến 250 con. Mối đe dọa chính là nạn săn bắt trộm và mất môi trường sống.', 'https://svw.vn/wp-content/uploads/2022/01/Ho-Dong-Duong-43.jpg', 5, 1),
(27, 'Voi châu Á', 'Elephas maximus', 'Là loài voi lớn thứ hai thế giới, nhỏ hơn Voi Châu Phi. Chúng nổi tiếng với trí thông minh cao, cấu trúc xã hội phức tạp và khả năng sử dụng vòi (ống dẫn mũi kéo dài) để hít thở, uống nước và cầm nắm.', 'Tai nhỏ hơn và hình tròn hơn so với Voi Châu Phi. Đầu có hai gờ nhô lên rõ rệt. Chỉ một số ít con đực có ngà (ngà voi cái thường rất nhỏ, không nhìn thấy). Da màu xám đen, nhiều nếp nhăn.', 'Phân bố rải rác ở 13 quốc gia, từ Ấn Độ, Sri Lanka, qua Đông Nam Á (bao gồm Việt Nam) đến Indonesia. Chúng sống trong rừng nhiệt đới, rừng rụng lá và đồng cỏ.', 'Nguy cấp (Endangered - EN) theo IUCN. Số lượng cá thể hoang dã ước tính chỉ còn khoảng $40,000$–$50,000$ con. Mối đe dọa chính là mất môi trường sống do phát triển và nạn săn bắt ngà (mặc dù ngà ít phổ biến hơn ở loài này).', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTQwgLNRORkrUW_8ivf3SEASewKUW5xeAkjTw&s', 5, 1),
(28, 'Mực ống', 'Bộ Teuthida', 'Là động vật thân mềm không xương sống, có 8 cánh tay và 2 xúc tu dài hơn. Chúng là những thợ săn nhanh nhẹn, sử dụng cơ chế đẩy phản lực để di chuyển trong nước.', 'Cơ thể thon dài, hình ống, được bao bọc bởi lớp áo cơ bắp. Có một vây tam giác ở cuối thân để ổn định và lái. Chúng có khả năng thay đổi màu sắc da nhanh chóng để ngụy trang và giao tiếp.', 'Toàn cầu, sống ở hầu hết các đại dương trên thế giới, từ vùng nước nông ven bờ đến vùng biển sâu thẳm.', 'Đa dạng theo từng loài. Hầu hết các loài mực ống thương mại phổ biến đều được xếp vào nhóm Ít quan tâm (Least Concern - LC). Tuy nhiên, một số loài mực khổng lồ hoặc mực nước sâu chưa được đánh giá đầy đủ.', 'https://cdn.zsoft.solutions/poseidon-web/app/media/Kham-pha-am-thuc/10.2023/091023-su-that-ve-muc-buffet-poseidon-01-jpg.jpg', 6, 2),
(29, 'Bạch tuộc', 'Bộ Octopoda', 'Là loài động vật thân mềm có 8 cánh tay (hoặc xúc tu) có giác hút. Chúng nổi tiếng với trí thông minh cao nhất trong số các loài không xương sống, có khả năng giải quyết vấn đề và sử dụng công cụ.', 'Không có xương (hoặc vỏ ngoài), cho phép chúng ép cơ thể qua những khe hẹp. Chúng có ba tim và máu màu xanh (do chứa đồng). Khả năng ngụy trang siêu hạng bằng cách thay đổi màu sắc và kết cấu da.', 'Toàn cầu, sống trong các đại dương và vùng biển trên khắp thế giới. Thường sống ở tầng đáy, ẩn mình trong các rạn san hô, hang đá hoặc cát.', 'Đa dạng theo từng loài. Hầu hết các loài bạch tuộc thương mại phổ biến đều được xếp vào nhóm Ít quan tâm (Least Concern - LC). Tuy nhiên, một số loài quý hiếm hoặc mới được phát hiện chưa được đánh giá đầy đủ.', 'https://upload.wikimedia.org/wikipedia/commons/5/57/Octopus2.jpg', 6, 2),
(30, 'Bào ngư', 'Chi Haliotis', 'Là loài động vật thân mềm (ốc biển) chỉ có một mảnh vỏ hình bầu dục, dẹt và có các hàng lỗ thở dọc theo mép vỏ. Thịt của chúng được coi là đặc sản có giá trị dinh dưỡng cao.', 'Vỏ ngoài thô ráp, nhưng lớp bên trong vỏ (xà cừ) có màu sắc lấp lánh và rất cứng. Chúng sử dụng chân cơ bắp khỏe để bám chặt vào đá dưới đáy biển. Lỗ thở dọc theo vỏ được dùng để thải nước và chất thải.', 'Sống ở các vùng biển ôn đới và nhiệt đới trên thế giới, thường bám vào các vách đá hoặc rạn san hô dọc bờ biển, nơi có dòng nước chảy xiết.', 'Đa dạng và đáng lo ngại. Do bị khai thác quá mức để lấy thịt và vỏ, nhiều loài bào ngư đã được xếp vào nhóm Nguy cấp (Endangered - EN) hoặc Cực kỳ nguy cấp (Critically Endangered - CR).', 'https://www.huongnghiepaau.com/wp-content/uploads/2018/07/bao-ngu-dinh-duong-cho-suc-khoe.jpg', 6, 2),
(31, 'Cua Đồng', 'Chi Parathelphusa', 'Là loài giáp xác nhỏ, sống dưới đáy bùn. Chúng là loài ăn tạp (omnivore), đóng vai trò quan trọng trong hệ sinh thái đồng ruộng. Cua đồng là nguyên liệu chính cho món canh riêu cua nổi tiếng.', 'Có hai càng (càng kìm) mạnh mẽ, một càng thường lớn hơn càng kia (ở con đực). Thân hình dẹp, vỏ (mai) cứng, có khả năng đào hang và sống được ở những nơi có bùn lầy, ẩm ướt.', 'Rộng rãi ở các vùng đồng bằng và nông thôn thuộc Đông Nam Á và Nam Á, đặc biệt là ở những khu vực có ruộng lúa, ao hồ, kênh rạch và các vùng nước ngọt nông.', 'Ít quan tâm (Least Concern - LC) (Đối với hầu hết các loài). Chúng sinh sản nhanh và rất phổ biến. Tuy nhiên, việc sử dụng thuốc trừ sâu và ô nhiễm nguồn nước có thể ảnh hưởng đến quần thể cục bộ.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQtTpfDBzSlpiZ3nHel9BBPMnKLOq9Fo9BOig&s', 7, 2),
(32, 'Bọ Cạp', 'Bộ Scorpiones', 'Là loài động vật chân đốt săn mồi, hoạt động chủ yếu về đêm (nocturnal). Chúng nổi tiếng với đốt đuôi chứa nọc độc và cặp càng (chân kìm) lớn dùng để bắt và giữ con mồi.', 'Cơ thể chia làm hai phần chính: đầu ngực và bụng. Có bốn cặp chân để di chuyển. Chúng có khả năng phát sáng dưới ánh sáng tia cực tím (UV), khiến chúng dễ dàng được phát hiện vào ban đêm.', 'Toàn cầu, phân bố rộng khắp các châu lục (trừ Nam Cực). Chúng thích nghi với nhiều môi trường sống khác nhau, từ sa mạc khô cằn đến rừng nhiệt đới, hang động và vùng núi cao.', 'Đa dạng. Hầu hết các loài bọ cạp phổ biến được xếp vào nhóm Ít quan tâm (Least Concern - LC). Tuy nhiên, một số loài địa phương đang bị đe dọa do mất môi trường sống và khai thác.', 'https://tmso.baotanglamdong.com.vn/wp-content/uploads/2022/08/BO-CAP-2.jpg', 7, 2),
(33, 'Rết', 'Lớp Chilopoda', 'Là loài động vật săn mồi, có cơ thể dài và dẹt, phân đốt rõ ràng. Chúng nổi tiếng là loài hoạt động về đêm (nocturnal) và rất nhanh nhẹn.', 'Mỗi đốt cơ thể rết có một cặp chân. Cặp chân đầu tiên được biến đổi thành hàm độc (forcipules), dùng để tiêm nọc độc vào con mồi. Kích thước rất đa dạng, từ vài milimet đến hơn 30 cm (như Rết Khổng Lồ Amazon).', 'Toàn cầu, phân bố rộng khắp các châu lục (trừ Nam Cực). Chúng sống ở những nơi ẩm ướt, tối tăm như dưới đá, gỗ mục, lá rụng, và trong đất.', 'Đa dạng. Hầu hết các loài phổ biến được xếp vào nhóm Ít quan tâm (Least Concern - LC). Tuy nhiên, một số loài rết sống trong hang động hoặc có phạm vi phân bố hẹp có thể bị đe dọa.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSnsrGZq6s9SSt1QNN5PpHaP6STz0CTk_VXVg&s', 7, 2),
(34, 'San hô', 'Lớp Anthozoa', 'San hô là các sinh vật biển nhỏ, gọi là polyp, sống cộng sinh với tảo đơn bào (zooxanthellae). Chúng tiết ra canxi cacbonat tạo thành bộ xương cứng (đá san hô), xây dựng nên các rạn san hô khổng lồ.', 'Hầu hết san hô sống thành tập đoàn (colonies). Có hai loại chính: San Hô Cứng (xây rạn) và San Hô Mềm. San hô lấy phần lớn năng lượng từ tảo cộng sinh (quang hợp) và săn bắt phù du bằng các xúc tu.', 'Chủ yếu ở các vùng biển nhiệt đới và cận nhiệt đới có nước ấm, nông và sạch (nơi ánh sáng mặt trời có thể chiếu tới tảo cộng sinh).', 'Cực kỳ đáng lo ngại. Nhiều loài san hô xây rạn bị xếp vào nhóm Nguy cấp (Endangered - EN) hoặc Cực kỳ nguy cấp (Critically Endangered - CR). Mối đe dọa chính là biến đổi khí hậu (gây hiện tượng tẩy trắng san hô), ô nhiễm và khai thác quá mức.', 'https://e.khoahoc.tv/photos/image/2019/07/18/san-ho-650.jpg', 8, 2),
(35, 'Sứa', 'Phần Medusozoa', 'Là loài động vật không xương sống, thân mềm, hình chuông hoặc dù, di chuyển chủ yếu bằng cách co bóp thân. Cơ thể chúng chứa hơn 95% là nước.', 'Không có não, tim, xương, hoặc mắt phức tạp. Chúng có xúc tu chứa tế bào châm (nematocysts) để bắt mồi và tự vệ. Tùy từng loài, nọc độc có thể từ vô hại đến gây tử vong (ví dụ: Sứa Hộp).', 'Toàn cầu, có mặt ở khắp các đại dương trên thế giới, từ vùng nước lạnh cực Bắc đến các vùng biển nhiệt đới, và cả ở một số vùng nước ngọt.', 'Ít được đánh giá. Hầu hết các loài sứa phổ biến (như Sứa Mặt Trăng) được xem là Ít quan tâm (Least Concern - LC). Thậm chí, quần thể sứa đang có xu hướng gia tăng ở nhiều nơi do đánh bắt quá mức các loài săn mồi của chúng.', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQc0pX40fx3NJUIyxNQmZsAtAH2p0EjrOMx-g&s', 8, 2),
(36, 'Hải Quỳ', 'Bộ Actiniaria', 'Là loài động vật săn mồi đơn độc, thân hình trụ, được gắn vào đáy biển hoặc đá. Phần miệng được bao quanh bởi các xúc tu có chứa nọc độc để bắt cá và các động vật nhỏ khác.', 'Hải quỳ là họ hàng gần của San hô và Sứa. Chúng sử dụng tế bào châm (nematocysts) để làm tê liệt con mồi. Một số loài nổi tiếng với mối quan hệ cộng sinh với Cá Hề (Clownfish) và Tôm Cảnh (Shrimp).', 'Toàn cầu, có mặt ở tất cả các đại dương, từ vùng nước nông gần bờ đến các vực sâu thẳm. Chúng thường sống bám vào các rạn san hô, đá ngầm hoặc chôn mình trong cát.', 'Ít được đánh giá. Hầu hết các loài phổ biến được xem là Ít quan tâm (Least Concern - LC). Tuy nhiên, một số loài cụ thể đang bị đe dọa do phá hủy môi trường sống (như rạn san hô) và bị thu thập quá mức cho mục đích nuôi cảnh.', 'https://aquariumcare.vn/upload/user/images/H%E1%BA%A3i%20Qu%E1%BB%B3%203.jpg', 8, 2);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `blog_comments`
--

CREATE TABLE `blog_comments` (
  `id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `blog_comments`
--

INSERT INTO `blog_comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 1, 1, 'hahahaha', '2026-01-01 22:50:41');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `blog_posts`
--

CREATE TABLE `blog_posts` (
  `id` int(11) NOT NULL,
  `day_number` varchar(10) NOT NULL,
  `image_url` text NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `blog_posts`
--

INSERT INTO `blog_posts` (`id`, `day_number`, `image_url`, `title`, `description`, `created_at`, `user_id`) VALUES
(1, '01/05', 'data:image/jpeg;base64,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', '🦜 Tình Bạn Đáng Yêu', 'Khoảnh khắc ngọt ngào ghi lại tình bạn thân thiết giữa một cô bé tóc vàng và chú vẹt mào (cockatiel). Chú vẹt nhẹ nhàng áp má vào mũi cô bé, thể hiện sự tin tưởng và gắn bó. Bức ảnh toát lên vẻ bình yên, ấm áp dưới ánh nắng tự nhiên, làm nổi bật lên mối liên kết đặc biệt giữa con người và động vật.', '2025-12-09 21:20:26', 1),
(2, '02/05', 'https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQJeFgP2YKCgdK6dGo5BQGOdtXrFVu85kJqaw&s', 'Vịt Lùn Và Thần Tượng Cuộc Đời', '\"Bạn có chắc đây là đường đến hồ bơi không? Cỏ này ngứa quá!\" Chú vịt con đứng thẳng, dường như đang chất vấn cậu bé về đường đi. Cậu bé, trong chiếc áo len cỡ lớn, cười toe toét, sẵn sàng làm hướng dẫn viên du lịch chuyên nghiệp cho vị khách lông vũ. Cả hai đang thảo luận về kế hoạch chinh phục cánh đồng vào buổi chiều. Chắc chắn là một cuộc họp nghiêm túc về kế hoạch bơi lội và tìm kiếm thức ăn nhẹ!', '2025-12-09 21:20:26', 2),
(3, '03/05', 'data:image/jpeg;base64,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', 'Liệu Pháp Ngủ Gật Hạng Sang', 'Cậu Vàng đã chính thức bước vào ca trực Gối Ôm kiêm Chuyên gia Trị Liệu Giấc Ngủ, và anh ấy đang làm việc cực kỳ hiệu quả! Nhà trị liệu bốn chân này đã hoàn thành xuất sắc nhiệm vụ đến nỗi cả \"khách hàng\" lẫn \"công cụ hỗ trợ\" (bản thân anh ấy) đều chìm vào giấc mơ ngọt ngào. Cái lưỡi thè ra kia chính là dấu hiệu cho thấy độ mềm mại đã đạt đến mức hoàn hảo, không thể chối cãi. Xin lưu ý: mọi nỗ lực làm phiền đều sẽ bị xử lý nghiêm bằng cái ngáp dài ồn ào và một cái lườm không hề thân thiện!', '2025-12-09 21:20:26', 1);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `cards`
--

CREATE TABLE `cards` (
  `id` int(11) NOT NULL,
  `icon` varchar(5) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Đang đổ dữ liệu cho bảng `cards`
--

INSERT INTO `cards` (`id`, `icon`, `title`, `description`) VALUES
(1, 'V', 'Ác là', 'Pica pica sericera (Gould, 1845)'),
(2, 'V', 'Báo gấm', 'Pardofelis nebulosa (Griffth, 1821)'),
(3, 'E', 'Báo hoa mai Đông Dương', 'Panthera pardus delacouri (Pocock, 1930)'),
(7, 'E', 'Báo lửa', 'Catopuma temminckii (Vigors et Horsfield, 1827)'),
(8, 'V', 'Bào ngư hình bầu dục', 'Haliotis ovina (Gmelin, 1791)'),
(9, 'V', 'Bào ngư vằn tai', 'Haliotis asinina (Linnaeus, 1758)'),
(10, 'T', 'Bồ câu nâu', 'Columba punicea (Blyth, 1842)'),
(11, 'T', 'Bồ câu Nicoba', 'Caloenas nicobarica nicobarica (Linnaeus, 1758)'),
(12, 'E', 'Bọ lá', 'Phyllium succiforlium (Linnaeus, ????)'),
(13, 'V', 'Bọ ngựa châu Âu', 'Mantis religiosa (Linnaeus, ????)'),
(14, 'R', 'Bồ nông chân xám', 'Pelecanus philippensis (Gmelin, 1789)'),
(15, 'V', 'Bò rừng', 'Bos javanicus (S’Alton, 1823)'),
(16, 'E', 'Bò tót Đông Dương', 'Bos gaurus readei'),
(17, 'E', 'Bò xám', 'Bos sauveli (Urbain, 1937)'),
(18, 'T', 'Bồng chanh rừng', 'Alcedo hercules (Laubmann, 1917)'),
(19, 'R', 'Bướm đuôi dài xanh lá chuối', 'Argemo maenas (Donbleday 1847)'),
(20, 'R', 'Bướm khế', 'Attacus atlas (Linnaeus 1758)');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `categories`
--

CREATE TABLE `categories` (
  `CategorID` int(11) NOT NULL,
  `Categories` text DEFAULT NULL,
  `TagID` int(11) DEFAULT NULL,
  `img` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `categories`
--

INSERT INTO `categories` (`CategorID`, `Categories`, `TagID`, `img`) VALUES
(1, 'Cá', 1, 'img_1_fish.jpg'),
(2, 'Lưỡng Cư', 1, 'img_2_amphibia.jpg'),
(3, 'Bò Sát', 1, 'img_3_reptilia.jpeg'),
(4, 'Chim', 1, 'img_4_aves.jpg'),
(5, 'Thú', 1, 'img_5_mammalia.jpg'),
(6, 'Thân Mềm', 2, 'img_6_mollusca.jpg'),
(7, 'Chân Khớp', 2, 'img_7_arthropoda.jpg'),
(8, 'Ruột Khoang', 2, 'img_8_cnidaria.jpg');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `tags`
--

CREATE TABLE `tags` (
  `TagID` int(11) NOT NULL,
  `Name` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `tags`
--

INSERT INTO `tags` (`TagID`, `Name`) VALUES
(1, 'Có Xương Sống'),
(2, 'Không Xương Sống');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `avatar` text DEFAULT NULL,
  `otp_code` varchar(6) DEFAULT NULL,
  `otp_expiry` datetime DEFAULT NULL,
  `otp_attempts` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`id`, `fullname`, `email`, `password`, `avatar`, `otp_code`, `otp_expiry`, `otp_attempts`) VALUES
(1, 'T279', 'tuanndm.24it@vku.udn.vn', '$2y$10$fVPVprdatldzqyclL0/8KOF4VEBTDyortnD9bdjADig1XSeCUO6fC', 'avatar_1_1766423647.jpg', '678658', '2026-01-01 23:49:25', 1),
(2, 'Phùng Anh Dũng', 'dungpa.24it@vku.udn.vn', '$2y$10$JRjUimwTUEdwLXZBvhniC.DIOpwv/ey1CfZkureJ4a36RllJY04vy', NULL, '821267', '2025-12-23 02:58:24', 0);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `animals`
--
ALTER TABLE `animals`
  ADD PRIMARY KEY (`id`),
  ADD KEY `FK_animals_categories` (`CategorID`),
  ADD KEY `FK_animals_tags` (`TagID`);

--
-- Chỉ mục cho bảng `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `post_id` (`post_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `blog_posts`
--
ALTER TABLE `blog_posts`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`CategorID`),
  ADD KEY `FK_categories_tags` (`TagID`);

--
-- Chỉ mục cho bảng `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`TagID`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `animals`
--
ALTER TABLE `animals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT cho bảng `blog_comments`
--
ALTER TABLE `blog_comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `blog_posts`
--
ALTER TABLE `blog_posts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `cards`
--
ALTER TABLE `cards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT cho bảng `categories`
--
ALTER TABLE `categories`
  MODIFY `CategorID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT cho bảng `tags`
--
ALTER TABLE `tags`
  MODIFY `TagID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `animals`
--
ALTER TABLE `animals`
  ADD CONSTRAINT `FK_animals_categories` FOREIGN KEY (`CategorID`) REFERENCES `categories` (`CategorID`) ON DELETE NO ACTION ON UPDATE NO ACTION,
  ADD CONSTRAINT `FK_animals_tags` FOREIGN KEY (`TagID`) REFERENCES `tags` (`TagID`) ON DELETE NO ACTION ON UPDATE NO ACTION;

--
-- Các ràng buộc cho bảng `blog_comments`
--
ALTER TABLE `blog_comments`
  ADD CONSTRAINT `blog_comments_ibfk_1` FOREIGN KEY (`post_id`) REFERENCES `blog_posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `blog_comments_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `FK_categories_tags` FOREIGN KEY (`TagID`) REFERENCES `tags` (`TagID`) ON DELETE NO ACTION ON UPDATE NO ACTION;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
